<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\CollectionField;
use App\Models\CollectionLocation;
use App\Models\Contact;
use App\Models\User;
use App\Models\CollectionType;
use App\Models\Goal;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCollectionRequest;
use App\Http\Requests\UpdateCollectionRequest;
use App\Models\CollectionsGroup;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Detecta se há filtros ativos (exceto paginação, trash e role)
        $filtersActive = collect($request->except(['page', 'trash', 'role']))
            ->filter(function ($v) {
                return !is_null($v) && trim($v) !== '';
            })
            ->count() > 0;
            
        $query = Collection::query()
            ->where('account_id', auth()->user()->account_id)
            ->with(['currentLocation', 'user.contact', 'contact', 'collectionsGroup']);

        // Total geral SEM filtro (apenas da conta)
        $totalTotal = Collection::where('account_id', auth()->user()->account_id)
            ->where('trash', $request->has('trash') && $request->trash == 1 ? 1 : 0)
            ->count();


        // Filtros opcionais
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->filled('collections_group_id')) {
            $query->where('collections_group_id', $request->collections_group_id);
        }
        if ($request->filled('patrimony_number')) {
            $query->where('patrimony_number', 'like', '%' . $request->patrimony_number . '%');
        }
        if ($request->filled('brand')) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }
        if ($request->filled('category')) {
            $query->whereHas('collectionType', function ($q) use ($request) {
                $q->where('category', $request->category);
            });
        }
        if ($request->filled('type')) {
            $query->where('type_id', $request->type);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('contact_id')) {
            $query->where('contact_id', $request->contact_id);
        }
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }
        if ($request->filled('goal_id')) {
            $query->where('goal_id', $request->goal_id);
        }
        if ($request->filled('location')) {
            $query->whereHas('currentLocation', function ($q) use ($request) {
                $q->where('location', 'like', '%' . $request->location . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->has('trash') && $request->trash == 1) {
            $query->where('trash', 1);
        } else {
            $query->where('trash', 0);
        }
        $collections = $query->orderBy('created_at', 'desc')->paginate(20);
        $totalFiltered = $collections->total();


        $categorySelectOptions = Collection::returnCategories();
        $collectionsGroupSelectOptions = CollectionsGroup::collectionsGroupSelectOptions();
        $typeSelectOptions = CollectionType::collectionTypeSelectOptions();
        $statusSelectOptions = Collection::returnStatus();
        $userSelectOptions = User::userSelectOptions();
        $contactsSelectOptions = Contact::contactsSelectOptions();
        $projectsSelectOptions = Project::projectsSelectOptions();
        $goalsSelectOptions = Goal::goalsSelectOptions();
        $trashStatus = $request->trash;

        return view('collections.indexCollections', compact(
            'collections',
            'categorySelectOptions',
            'typeSelectOptions',
            'statusSelectOptions',
            'userSelectOptions',
            'contactsSelectOptions',
            'projectsSelectOptions',
            'goalsSelectOptions',
            'trashStatus',
            'totalTotal',
            'totalFiltered',
            'filtersActive',
            'collectionsGroupSelectOptions',
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $types = CollectionType::where('account_id', auth()->user()->account_id)
            ->orderBy('name')
            ->pluck('name', 'id');

        $status = Collection::returnManualStatus();
        $contactsSelectOptions = Contact::contactsSelectOptions();
        $collectionsGroupSelectOptions = CollectionsGroup::collectionsGroupSelectOptions();
        $projectsSelectOptions = Project::projectsSelectOptions();
        $goalsSelectOptions = Goal::goalsSelectOptions();
        $customFields = CollectionField::ofCurrentAccount()->active()->usedInForms()->with('types')->orderByDesc('is_global')->ordered()->get();

        return view('collections.createCollection', compact(
            'types',
            'customFields',
            'status',
            'contactsSelectOptions',
            'collectionsGroupSelectOptions',
            'projectsSelectOptions',
            'goalsSelectOptions',
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCollectionRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCollectionRequest $request)
    {
        $data = $request->all();
        $collection = new Collection();
        $collection->fill($data);
        $collection->account_id = auth()->user()->account_id;
        $collection->user_id = auth()->user()->id;
        $collection->fillCustomFields($request->customFields(), $request->input('custom_fields', []), $request->input('custom_fields_clear', []));
        $collection->save();

        // Criar localização inicial se fornecida
        if ($request->has('initial_location')) {
            CollectionLocation::create([
                'collection_id' => $collection->id,
                'user_id' => auth()->user()->id,
                'location' => $request->initial_location,
                'notes' => $request->location_notes,
                'moved_at' => now(),
                'is_current' => true,
            ]);
        }

        return redirect()->route('collection.show', [$collection])
            ->with('success', 'Item do acervo criado com sucesso!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function show(Collection $collection)
    {
        $collection->load(['user.contact', 'currentLocation.user.contact', 'locations.user.contact', 'collectionsGroup']);
        $customFields = CollectionField::applicableTo($collection->type_id);
        // valores guardados de campos que não estão (mais) no tipo do item ou foram desativados:
        // continuam visíveis, para nenhum dado preenchido sumir da tela
        // (applicableTo já inclui os campos gerais, então eles nunca caem aqui)
        $otherFields = CollectionField::ofCurrentAccount()
            ->whereIn('key', array_keys($collection->custom_fields ?? []))
            ->whereNotIn('id', $customFields->pluck('id'))
            ->ordered()
            ->get();

        return view('collections.showCollection', compact('collection', 'customFields', 'otherFields'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function edit(Collection $collection)
    {

        $categories = Collection::returnCategories();
        $types = CollectionType::where('account_id', auth()->user()->account_id)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();
        $status = Collection::returnManualStatus();
        // $usersSelectOptions = User::myUsers();
        $contactsSelectOptions = Contact::contactsSelectOptions();
        $collectionsGroupSelectOptions = CollectionsGroup::collectionsGroupSelectOptions();
        $projectsSelectOptions = Project::projectsSelectOptions();
        $goalsSelectOptions = Goal::goalsSelectOptions();
        $customFields = CollectionField::ofCurrentAccount()->active()->usedInForms()->with('types')->orderByDesc('is_global')->ordered()->get();

        return view('collections.editCollection', compact(
            'collection',
            'customFields',
            'categories',
            'types',
            'status',
            // 'usersSelectOptions',
            'contactsSelectOptions',
            'collectionsGroupSelectOptions',
            'projectsSelectOptions',
            'goalsSelectOptions',
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCollectionRequest  $request
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCollectionRequest $request, Collection $collection)
    {
        $data = $request->all();
        // Item emprestado: a situação só muda pela devolução do empréstimo
        if ($collection->status === 'in use') {
            unset($data['status']);
        }
        $collection->fill($data);
        $collection->fillCustomFields($request->customFields(), $request->input('custom_fields', []), $request->input('custom_fields_clear', []));
        $collection->save();

        return redirect()->route('collection.show', [$collection])
            ->with('success', 'Item do acervo atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function destroy(Collection $collection)
    {
        $collection->delete();

        return redirect()->route('collection.index')
            ->with('success', 'Item do acervo removido com sucesso!');
    }

    /**
     * Move the specified resource to trash.
     *
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function trash(Collection $collection)
    {
        $collection->trash = 1;
        $collection->save();

        return redirect()->route('collection.index')
            ->with('success', 'Item movido para lixeira!');
    }

    /**
     * Restore the specified resource from trash.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        $collection = Collection::where('account_id', auth()->user()->account_id)
            ->findOrFail($id);
        $collection->trash = 0;
        $collection->save();

        return redirect()->route('collection.show', [$collection])
            ->with('success', 'Item restaurado da lixeira!');
    }

    /**
     * Revela o valor de um campo do tipo Senha (protegida), só quando o usuário clica em "Mostrar".
     * A conta do item já é checada no middleware roles.
     */
    public function revealSecret(Collection $collection, string $key)
    {
        $field = CollectionField::ofCurrentAccount()
            ->where('key', $key)
            ->where('type', \App\Enums\CustomFieldType::Secret->value)
            ->firstOrFail();

        $value = \App\Enums\CustomFieldType::decryptSecret($collection->custom_fields[$field->key] ?? null);
        abort_if($value === null, 404);

        return response()->json(['value' => $value])->header('Cache-Control', 'no-store');
    }

    /**
     * Add a new location to the collection.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Collection  $collection
     * @return \Illuminate\Http\Response
     */
    public function addLocation(Request $request, Collection $collection)
    {
        $request->validate([
            'location' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'moved_at' => 'nullable|date',
        ]);

        // Marcar todas as localizações anteriores como não atuais
        CollectionLocation::where('collection_id', $collection->id)
            ->update(['is_current' => false]);

        // Criar nova localização
        CollectionLocation::create([
            'collection_id' => $collection->id,
            'user_id' => auth()->user()->id,
            'location' => $request->location,
            'notes' => $request->notes,
            'moved_at' => $request->moved_at ?? now(),
            'is_current' => true,
        ]);

        return redirect()->route('collection.show', [$collection])
            ->with('success', 'Localização atualizada com sucesso!');
    }
}
