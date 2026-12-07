<?php

namespace App\Http\Controllers\Operational;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Models\BankAccount;
use App\Models\Contact;
use App\Models\Task;
use App\Models\Attachment;
use App\Models\Company;
use App\Models\Image;
use App\Models\Journey;
use App\Models\Opportunity;
use App\Models\Project;
use App\Models\User;
use App\Requests\App\Http\Requests\StoreTextRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PDF;
use DateTime;

class TaskController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        $today = date('Y-m-d');
        $tasks = Task::filterTasks($request);

        foreach ($tasks as $task) {
            if ($task->status == 'fazer' AND $task->journeys()->exists()) {
                $task->status = 'fazendo';
            }
        }

        $teamTasksPending = Task::where('account_id', auth()->user()->account_id)
                ->where('status', 'fazer')
                ->where('trash', '!=', 1)
                ->get();

        $teamTasksEmergencyAmount = $teamTasksPending->where('account_id', auth()->user()->account_id)
                ->where('priority', 'emergência')
                ->count();

        $myTasksPendingAmount = $teamTasksPending->where('user_id', auth()->user()->id)
                ->count();

        $myTasksEmergencyAmount = $teamTasksPending->where('user_id', auth()->user()->id)
                ->where('priority', 'emergência')
                ->count();

        $contacts = Contact::where('account_id', auth()->user()->account_id)
                ->orderBy('NAME', 'ASC')
                ->get();

        $companies = Company::where('account_id', auth()->user()->account_id)
                ->orderBy('NAME', 'ASC')
                ->get();

        $users = User::myUsers();
        $status = Task::returnStatus();
        $departments = Task::returnDepartments();
        $priorities = Task::returnPriorities();

        $trashStatus = request()->trash;

        return view('tasks.index', compact(
                        'tasks',
                        'teamTasksEmergencyAmount',
                        'myTasksPendingAmount',
                        'myTasksEmergencyAmount',
                        'contacts',
                        'companies',
                        'users',
                        'today',
                        'status',
                        'departments',
                        'priorities',
                        'trashStatus',
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request) {
        if($request->contact) {
            $contact = Contact::find($request->contact);
        }else{
            $contact = null;
        }

        if($request->name) {
            $name= $request->name;
        }else{
            $name = null;
        }

        if($request->department) {
            $department= $request->department;
        }else{
            $department = null;
        }
        
        if ($request->department == 'desenvolvimento') {
            $opportunities = Opportunity::openOpportunitiesDevelopment();
        } else {
            $opportunities = Opportunity::openOpportunities();
        }

        $contacts = Contact::where('account_id', auth()->user()->account_id)
                ->orderBy('NAME', 'ASC')
                ->get();

        $users = User::myUsers();

        $companies = Company::where('account_id', auth()->user()->account_id)
                ->orderBy('NAME', 'ASC')
                ->get();

        $today = date("Y-m-d");
        $departments = Task::returnDepartments();
        $status = Task::returnStatus();
        $priorities = Task::returnPriorities();

        // campos enviados por request
        $taskName = $request->task_name;
        $opportunityId = $request->opportunity_id;
        $opportunityName = $request->opportunity_name;
        $opportunityContactName = $request->contact_name;
        $opportunityContactId = $request->contact_id;
        $taskAccountName = $request->account_name;
        $taskAccountId = $request->account_id;
        $department = 'vendas';
        
        $dateDue = new DateTime('now');
        $dateDue = $dateDue->add(new \DateInterval('P5D')); 
        $dateDue = $dateDue->format('Y-m-d'); 

        return view('tasks.create', compact(
                        'users',
                        'name',
                        'department',
                        'contact',
                        'contacts',
                        'companies',
                        'taskName',
                        'today',
                        'departments',
                        'status',
                        'priorities',
                        'taskName',
                        'opportunityId',
                        'opportunityName',
                        'opportunityContactName',
                        'opportunityContactId',
                        'taskAccountName',
                        'taskAccountId',
                        'department',
                        'opportunities',
                        'dateDue',
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTaskRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTaskRequest $request) {
        $task = new Task();
        $task->fill($request->all());
        $task->account_id = auth()->user()->account_id;
        $task->status = 'fazer';
        $dateStart = new DateTime($request->date_due . " " . $request->time_due);
        $task->date_due = $dateStart->format('Y-m-d H:i:s');
        $task->save();

        $this->handleImageUpload($request, $task);
        $this->handleAttachmentUpload($request, $task);

        // Se veio de um projeto, retorna para o projeto
        if ($request->project_id) {
            return redirect()->route('project.show', [$request->project_id])
                ->with('success', 'Tarefa criada com sucesso!');
        }

        // Caso contrário, vai para a página da tarefa criada
        return redirect()->route('task.show', [$task]);
    }

    /**
      Store específico para salvar tarefas do tipo BUG
     */
    public function storeBug(Request $request) {
        $task = new Task();
        $task->account_id = 1;
        $task->user_id = 7;
        $task->date_start = date('Y-m-d');
        $task->department = 'desenvolvimento';
        $task->contact_id = auth()->user()->contact_id;
        $task->company_id = 7;
        $task->priority = $request->priority;
        $task->status = 'fazer';
        $task->type = 'bug';
        $task->name = "BUG: $request->module de " . $task->contact->name;
        $task->description = $task->contact->name . " encontrou um problema em " . mb_strtoupper($request->module, 'UTF-8') . " quando estava " . mb_strtoupper($request->action, 'UTF-8') . "<br><br> Ele adicionou: " . html_entity_decode($request->description);

        $DateTime = new DateTime($request->date_start);
        $DateTime->add(new \DateInterval("P1D"));
        $task->date_due = $DateTime->format('Y-m-d');

//        $authEmail = auth()->user()->email;
//        $authContact = Contact::where('email', $authEmail)
//                ->where('account_id', 1)
//                ->first();
//        $authCompany = Company::whereHas('contacts', function($query) use($authContact) {
//            $query->where('contacts.id', $authContact->id);
//        })
//                ->first();
//        $task->company_id = $authCompany->id;

        $task->save();

        if ($request->file('image')) {
            $image = new Image();
            $image->account_id = 1;
            $image->task_id = $task->id;
            $image->type = 'bug';
            $image->name = 'bug report - tarefa ' . $task->id;
            $image->status = 'disponível';
            $path = $request->file('image')->store('bugs_images');
            $image->path = $path;
            $image->save();
        }

        $journeys = Journey::where('task_id', $task->id)
                ->get();

//        return redirect()->route('task.bug', ['message' => 'Obrigado, por relatar um problema. Já encaminhamos para o responsável técnico']);
        return redirect()->back()->with('message', 'Obrigado por reportar seu problema. Já estamos encaminhando as informações para o técnico responsável!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\tasks  $task
     * @return \Illuminate\Http\Response
     */
    public function show(Task $task) {
        $today = date('Y-m-d');

        $totalDuration = 0;
        foreach ($task->journeys as $journey) {
            $totalDuration = $totalDuration + $journey->duration;
        }
        if ($task->status == 'fazer' AND $task->journeys()->exists()) {
            $task->status = 'fazendo';
        }
        
        $status = $task->status;
        $priority= $task->priority;

        $openJourney = Journey::myOpenJourney();

        $task->load(['images', 'attachments']);

        return view('tasks.show', compact(
                        'today',
                        'task',
                        'totalDuration',
                        'status',
                        'priority',
                        'openJourney',
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\tasks  $task
     * @return \Illuminate\Http\Response
     */
    public function edit(Task $task) {
        $task->load(['images', 'attachments']);
        
        $contacts = Contact::where('account_id', auth()->user()->account_id)
                ->orderBy('NAME', 'ASC')
                ->get();

        $companies = Company::where('account_id', auth()->user()->account_id)
                ->orderBy('NAME', 'ASC')
                ->get();

        $users = User::myUsers();

        $opportunities = Opportunity::openOpportunities();
        $projects = Project::getProjects();

        $departments = Task::returnDepartments();
//        $stages = Task::returnStages();
        $status = Task::returnStatus();
        $priorities = Task::returnPriorities();
        $taskStages = Task::returnTaskStages($task);

        return view('tasks.edit', compact(
                        'task',
                        'users',
                        'opportunities',
                        'projects',
                        'contacts',
                        'companies',
                        'departments',
                        'status',
                        'priorities',
                        'taskStages',
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\StoreTaskRequest  $request
     * @param  \App\tasks  $task
     * @return \Illuminate\Http\Response
     */
    public function update(StoreTaskRequest $request, Task $task) {
        $task->fill($request->all());
        $dateDue = new DateTime($request->date_due . " " . $request->time_due);
        $task->date_due = $dateDue->format('Y-m-d H:i:s');

        if (isset($request->cancelado)) {
            $task->status = 'cancelado';
            $task->date_conclusion = "";
        } elseif (isset($request->aguardar)) {
            $task->status = 'aguardar';
            $task->date_conclusion = "";
        } elseif (isset($request->date_conclusion)) {
            $task->status = 'feito';
        } else {
            $task->status = 'fazer';
        }

        $task->save();
        $this->handleImageUpload($request, $task);
        $this->handleAttachmentUpload($request, $task);

        return redirect()->route('task.show', [$task]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\tasks  $task
     * @return \Illuminate\Http\Response
     */
    public function destroy(task $task) {
        $task->delete();
        return redirect()->action('Operational\\TaskController@index');
    }

    public function duration(start_time $start_time, end_time $end_time) {
        $this->$end_time->subHour(1);
        return $this;
    }

    public function sendToTrash(Task $task) {
        $task->trash = 1;
        $task->save();

        return redirect()->action('Operational\\TaskController@index');
    }

    public function restoreFromTrash(Task $task) {
        $task->trash = 0;
        $task->save();

        return redirect()->back();
    }

// Gera PDF da fatura
    public function createPDF(Task $task) {
        $journeys = Journey::where('task_id', $task->id)
//                ->with('product', 'opportunity')
                ->get();

        $totalDuration = 0;
        foreach ($task->journeys as $journey) {
            $totalDuration = $totalDuration + $journey->duration;
        }

        $bankAccounts = BankAccount::where('id', auth()->user()->account_id)
                ->where('status', 'LIKE', 'recebendo')
                ->with([
                    'account',
                    'bank',
                ])
                ->get();

        if ($task->company_id) {
            $email = $task->company->email;
            $phone = $task->company->phone;
            $address = $task->company->address;
            $city = $task->company->city;
            $state = $task->company->state;
            $country = $task->company->country;
            $companyName = $task->company->name;
            $companyCnpj = $task->company->cnpj;
        } else {
            $email = $task->contact->email;
            $phone = $task->contact->phone;
            $address = $task->contact->address;
            $city = $task->contact->city;
            $state = $task->contact->state;
            $country = $task->contact->country;
            $companyName = null;
            $companyCnpj = null;
        }

        $data = [
            'accountLogo' => $task->account->logo,
            'accountPrincipalColor' => $task->account->principal_color,
            'accountName' => $task->account->name,
            'accountEmail' => $task->account->email,
            'accountPhone' => $task->account->phone,
            'accountAddress' => $task->account->address,
            'accountCity' => $task->account->city,
            'accountState' => $task->account->state,
            'accountCnpj' => $task->account->cnpj,
            'bankAccounts' => $bankAccounts,
            'taskIdentifier' => $task->id,
            'taskName' => $task->name,
//            'invoiceDescription' => $invoice->description,
//            'invoiceDiscount' => $invoice->discount,
//            'invoiceInstallmentValue' => $invoice->installment_value,
//            'invoiceNumberInstallmentTotal' => $invoice->number_installment_total,
//            'invoiceTotalPrice' => $invoice->totalPrice,
//            'invoiceDiscount' => $invoice->discount,
            'taskDateStart' => $task->date_start,
            'taskDateDue' => $task->date_due,
//            'invoiceTotalPrice' => $invoice->totalPrice,
            'taskTotalDuration' => $totalDuration,
            'taskDescription' => $task->description,
            'customerName' => $task->contact->name,
            'companyName' => $companyName,
            'companyCnpj' => $companyCnpj,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'country' => $country,
            'journeys' => $journeys,
////			'deadline' => $deadline,
        ];

        return pdfFromView('tasks.createPdf', compact('data'), 'Relatório de execução.pdf');
    }

    public function createBug() {
        $priorities = Task::returnPriorities();
        $modules = Task::returnBugModules();
        $actions = Task::returnBugActions();

        return view('tasks.createBug', compact(
                        'priorities',
                        'modules',
                        'actions',
        ));
    }

    // chama o método que completa a tarefa e direciona para a view show
    public function completeTask(task $task) {
        Task::completeTask($task);

        return redirect()->route('task.show', compact(
                                'task',
        ));
    }

    // agenda mensal: as tarefas de um usuário da conta (padrão: o próprio) com prazo no mês, em grade de semanas
    public function monthlyCalendar(Request $request) {
        $month = preg_match('/^\d{4}-\d{2}$/', (string) $request->mes)
            ? \Carbon\Carbon::createFromFormat('Y-m-d', $request->mes . '-01')->startOfDay()
            : now()->startOfMonth();

        $users = User::myUsers();
        $userId = $users->contains('id', $request->user_id) ? (int) $request->user_id : auth()->user()->id;
        $showDone = $request->boolean('concluidas');

        // a grade começa na segunda antes do dia 1 e termina no domingo depois do último dia
        $gridStart = $month->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);

        $tasks = Task::where('account_id', auth()->user()->account_id)
                ->where('user_id', $userId)
                ->whereBetween('date_due', [$gridStart->format('Y-m-d 00:00:00'), $gridEnd->format('Y-m-d 23:59:59')])
                ->whereIn('status', $showDone ? ['fazer', 'aguardar', 'feito'] : ['fazer', 'aguardar'])
                ->where('trash', '!=', 1)
                ->with('journeys')
                ->orderBy('date_due')
                ->get()
                ->groupBy(fn ($task) => dateOnly($task->date_due));

        $weeks = [];
        for ($day = $gridStart->copy(); $day <= $gridEnd; $day->addDay()) {
            $weeks[intdiv((int) $gridStart->diffInDays($day), 7)][] = $day->copy();
        }

        return view('tasks.monthly_calendar', [
            'month' => $month,
            'monthName' => returnMonth($month->month),
            'previousMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
            'weeks' => $weeks,
            'tasks' => $tasks,
            'users' => $users,
            'userId' => $userId,
            'showDone' => $showDone,
        ]);
    }

    /**
     * Handle image upload for task
     */
    private function handleImageUpload(Request $request, Task $task)
    {
        if ($request->file('image')) {
            $image = new Image();
            $image->account_id = auth()->user()->account_id;
            $image->task_id = $task->id;
            $image->type = 'tarefa';
            $image->name = 'Imagem da tarefa ' . $task->name;
            $image->status = 'disponível';
            $path = $request->file('image')->store('customers_images', 'public');
            $image->path = $path;
            $image->save();
        }
    }

    /**
     * Handle PDF/attachment upload for task
     */
    private function handleAttachmentUpload(Request $request, Task $task)
    {
        if ($request->file('attachment')) {
            $attachment = new Attachment();
            $attachment->account_id = auth()->user()->account_id;
            $attachment->task_id = $task->id;
            $attachment->type = 'pdf';
            $attachment->name = $request->file('attachment')->getClientOriginalName();
            $attachment->status = 'disponível';
            $path = $request->file('attachment')->store('customers_attachments', 'public');
            $attachment->path = $path;
            $attachment->save();
        }
    }

}
