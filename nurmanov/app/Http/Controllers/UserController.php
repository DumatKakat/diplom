<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddChiefRequest;
use App\Http\Requests\AddDepartamentRequest;
use App\Http\Requests\AddEmployeeRequest;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\DeleteDepartamentRequest;
use App\Http\Requests\DeleteEmployeeRequest;
use App\Http\Requests\deleteUserRequest;
use App\Http\Requests\RegRequest;
use App\Http\Requests\UpdateDepartamentEmployeeRequest;
use App\Http\Requests\UpdateDepartamentRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\ChiefsInfo;
use App\Http\Resources\EmployeeInfo;
use App\Http\Resources\EmployeeResource;
use App\Http\Resources\EmployeesResource;
use App\Http\Resources\showEmployeeResource;
use App\Http\Resources\ShowUserResource;
use App\Http\Resources\UserInfo;
use App\Http\Resources\UserInfoResource;
use App\Http\Resources\UserResource;
use App\Models\Chief;
use App\Models\cr;
use App\Models\Departament;
use App\Models\Employee;
use App\Models\Employees;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;

class UserController extends Controller
{

     public function updateUser(UpdateUserRequest $request)
    {
        $admin = User::where('id',Auth::id())->first(); 
        if ($admin->role == 'admin') {
            $user = User::where('id', $request->user_id)->first();
            // return $user;
            if ($user != null) {
                $user->update([
                    'first_name' => $request->first_name,
                    'second_name' => $request->second_name,
                    'birth_date' => $request->birth_date,
                    'email' => $request->email,
                    'password' => $request->password != '' ? Hash::make($request->password) : $user->password,
                ]); 
                return response(['message' => 'Данные пользователя обновлены'],200);
            }
             return response(['message'=>'Сотрудник не найден'],422);
        }
        return response(['message'=>'У вас нет прав'],422);
    }

    public function deleteUser(deleteUserRequest $request)
    {
        $admin = User::where('id',Auth::id())->first();
        if ($admin->role == 'admin') {
            $user = User::where('id', $request->user_id)->first();
            $user->delete();
            return response(['message'=>'Пользователь удален'],200);
        }
        return response(['message' => 'У вас нет прав'],422);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function delEmployee(DeleteEmployeeRequest $request)
    {
        $admin = User::where('id', Auth::id())->first(); 

        if ($admin->role == 'admin') {
            $chief = Chief::where('user_id', $request->user_id)->first();
            // return $chief;
            if ($chief) {
                // $departament = Departament::where('chief_id', $chief->id)->first();
                // $departament->chief_id = null;
                // $departament->save();
                $chief->delete(); 
                User::where('id', $request->user_id)->update([
                    'role' => 'user',
                ]);
                return response(['message' => 'Сотрудник удален'],200);
            }
        }
        if ($admin->role == 'admin' || $admin->role == 'chief') {
            $departament = $admin->role == "chief" ? $admin->chief->departament != null ? $admin->chief->departament->id : null : null;
            // return ['departament' => $departament];
            $employee = Employee::where('user_id', $request->user_id)
                ->when($departament != null, function (Builder $query, int $departament) {
                    $query->where('departament_id', $departament);
                })
                ->first();
            // return ['employee' => $employee];
            if ($employee) {
                $employee->delete();
                User::where('id', $request->user_id)->update([
                    'role' => 'user',
                ]);
                // return [$employee];
                return response(['message' => 'Сотрудник удален'],200);
            }else{
                return response(['message'=>'Сотрудник не найден'],422);
            }
        }
        return response(['message'=>'У вас нет прав'],422);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function updatePost(UpdatePostRequest $request)
    {
        $user = User::where('id', Auth::id())->first(); 
        if ($user->role == 'admin') {
            $chief = Chief::where('user_id', $request->user_id)->first();
            if ($chief != null) {
                $chief->update([
                    'post' => $request->post,
                    'INN' => $request->INN,
                ]); 
                return response(['message' => 'Данные руководителя обновлены'],200);
            }
        }
        if ($user->role == 'admin' || $user->role == 'chief') {
            
            // $departament = $user->role == "chief" ?  $user->chief->departament != null ? $user->chief->departament->id : null : null;
            
            $employee = Employee::where('user_id', $request->user_id)
                // ->when($departament != null, function ($query, int $departament) {
                //     $query->where('departament_id', $departament);
                // })
                ->first();
            // return $request;
            if ($employee != null) {
                $employee->update([
                    'post' => $request->post,
                    'INN' => $request->INN,
                    'departament_id' => $request->departament_id != '' ? $request->departament_id : $employee->departament_id,
                ]);
                return response(['message' => 'Данные сотрудника обновлены'],200);
            }else{
                return response(['message'=>'Сотрудник не найден'],422);
            }
        }
        return response(['message'=>'У вас нет прав'],422);
    }

    /**
     * Display the specified resource.
     */
    public function updateDepartament(UpdateDepartamentRequest $request)
    {
        $admin = User::where('id',Auth::id())->first();
        if ($admin->role == 'admin') {
            Departament::where('id',$request->departament_id)->update([
                'name' => $request->name,
                'chief_id' => $request->chief_id,
            ]);
            return response(['message'=>'Отдел обновлен'],200);
        }
        return response(['message' => 'У вас нет прав'],422);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function addDepartament(AddDepartamentRequest $request)
    {
        $admin = User::where('id',Auth::id())->first();
        $departament = Departament::where('chief_id', $request->chief_id)->first();
        if ($admin->role == 'admin') {
            if (!$departament) {
                Departament::create([
                    'name' => $request->name,
                    'chief_id' => $request->chief_id,
                ]);
                return response(['message'=>'Отдел создан'],200);
            }
            return response(['message' => 'Департамент уже создан'],422);
        }
        return response(['message' => 'У вас нет прав'],422);
    }
  
    public function delDepartament(DeleteDepartamentRequest $request)
    {
        $admin = User::where('id',Auth::id())->first();
        if ($admin->role == 'admin') {
            Departament::where('id', $request->departament_id)->delete();
            return response(['message'=>'Отдел удален'],200);
        }
        return response(['message' => 'У вас нет прав'],422);
    }

    /**
     * Update the specified resource in storage.
     */
    public function addEmployee(AddEmployeeRequest $request)
    {
        $admin = User::where('id',Auth::id())->first();
        // return $admin;
        $user = User::where('id', $request->user_id)->first();
        if ($admin->role == 'admin' && $user->role != 'admin') {
            $employee = Employee::where('user_id', $request->user_id)->first();
            if (!$employee) {
                $user->update([
                    'role' => 'employee',
                ]);
    
                Employee::create([
                    'user_id' => $user->id,
                    'post' => $request->post,
                    'INN' => $request->INN,
                    'departament_id' => $request->departament_id,
                ]);
                return response(['message'=>'Аккаунт сотрудника создан'],200);
            }
            return response(['message'=>'Такой сотрудник уже добавлен'], 422);
        }
        return response(['message' => 'У вас нет прав'],422);
    } 

    /**
     * Remove the specified resource from storage.
     */
    public function addChief(AddChiefRequest $request)
    {
        // Проверка на существования такого же 
        $admin = User::where('id',Auth::id())->first();
        $user = User::where('id', $request->user_id)->first();
        if ($admin->role == 'admin' && $user->role != 'admin') {

            $chief = Chief::where('user_id',$request->user_id)->first();
            if (!$chief) {
                $user->update([
                    'role' => 'chief',
                ]);
    
                Chief::create([
                    'user_id' => $user->id,
                    'post' => $request->post,
                    'INN' => $request->INN,
                ]);
                return response(['message'=>'Аккаунт начальника создан'],200);
            }
            return response(['message'=>'Такой пользователь уже добавлен'], 422 );  
        }
        return response(['message' => 'У вас нет прав'],422);

    }

    public function authApi(AuthRequest $request){
        $user = User::where('email',$request->email)->first();
        // dd($user->password);
        if(Hash::check($request->password,$user->password)){
            Auth::login($user);
            $token = $user->createToken('auth')->plainTextToken;
            return response(["token"=> $token,'role' => $user->role],200);
        }else{
            return response(['errors'=> ['password' => ['Не правильный логин или пароль']], 'message' => 'Не правильный логин или пароль'],422);
        }
    }

    public function regApi(RegRequest $request)
    {

        $user = new User;
        $user->first_name =  $request->first_name;
        $user->second_name =  $request->second_name;
        $user->email =  $request->email;
        $user->password = Hash::make($request->password);
        $user->birth_date = $request->birth_date;
        $user->role = 'user';
        $user->save();

        $token = $user->createToken('auth')->plainTextToken;

        return ["token"=> $token, 'role' => $user->role];

    }

    public function logoutApi(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response(['message'=>'Вы вышли из учетной записи'],200);
    }

    // Новые функции

    public function updateDepartamentEmployee(UpdateDepartamentEmployeeRequest $request){
        $user = User::where('id', Auth::id())->first(); 
        if ($user->role == 'admin' || $user->role == 'chief') {
            
            $departament = $user->role == "chief" ? $user->chief->departament->id : null;
            
            $employee = Employee::where('user_id', $request->user_id)
                ->when($departament, function ($query, int $departament) {
                    $query->where('departament_id', $departament);
                })
                ->first();

            if ($employee != null) {
                $employee->update([
                    'departament_id' => $request->departament_id,
                ]);
                return response(['message' => 'Отдел сотрудника обновлен'],200);
            }else{
                return response(['errors'=>'Сотрудник не найден'],422);
            }
        }
        return response(['errors'=>'У вас нет прав'],422);
    }

    // Функции show

    public function show(){
        $user = User::where('id', Auth::id())->with('chief', 'employee')->first();
        return ['user' => $user];
    }
    public function showUsers(){
        $user = User::where('id', Auth::id())->first();
        if ($user->role == 'admin') {
            $users = User::where('role', '!=', 'admin')->with('employee','chief')->get();
            $users = ShowUserResource::collection($users);
            $chiefs = Chief::with('user','departament')->get();
            $chiefs = ChiefsInfo::collection($chiefs);
            $employees = Employee::with('user','departament')->withCount(['tasks as completed_count' => function($q)
            {
                $q->where('status', 'completed');
            }])->withCount('tasks')->get();
            $employees = EmployeeInfo::collection($employees);
            return ['users' => $users, 'chiefs' => $chiefs, 'employees' => $employees];
        }
        else if ($user->role == 'chief') {
            $chief = Chief::where('user_id', Auth::id())->first();
            // return $chief;
            $departament = Departament::where('chief_id', $chief->id)->first();
            $employees = Employee::where('departament_id', $departament->id)->with('user','courses','departament')
            ->withCount('courses')->with(array('tasks' => function($q)
            {
                // $minDate = date('d.m.Y', strtotime('-2 week'));
                // $maxDate = date('d.m.Y');
                $q->where('status', 'completed');
                // $q->where('deadline', '<', $maxDate);
            }))->withCount(['tasks as completed_count' => function($q){
                $q->where('status', 'completed');
            }])
            ->withCount('tasks')->get();
            $employees = EmployeeInfo::collection($employees);
            return ['employees' => $employees, 'date' =>  date('d.m.Y')];
        }
        else if($user->role == 'employee'){
            $employees = Employee::where('user_id', $user->id)->
            with('user','departament')->withCount(['tasks as completed_count' => function($q)
            {
                $q->where('status', 'completed');
            }])->withCount('tasks')->get();
            $employees = EmployeeInfo::collection($employees);
            return ['employees' => $employees];
        }
    }
    public function showDepartaments($userId) {
        if ($userId != 0) {
            $employee = Employee::where('user_id', $userId)->first();
            $chief = Chief::where('user_id', $userId)->first();
            $departaments = $employee != null 
            ? Departament::where('id', '!=', $employee->departament_id)->get() 
            : Departament::where('chief_id', '!=', $chief->id)->get();
        }else{
            $departaments = Departament::withCount(['tasks as completed_count' => function($q)
            {
                $q->where('status', 'completed');
            }])->withCount('tasks')->withCount('employees')->with('user')->get();
        }
        return ['departaments' => $departaments];
    }
    public function showEmployees(){
        $chief = Chief::where('user_id', Auth::id())->first();
        if ($chief != null) {
            $departament = Departament::where('chief_id', $chief->id)->first();
            $departament = Employee::where('departament_id', $departament->id)->with('user')->get();
            $departament = EmployeeInfo::collection($departament);
            return ['departament' => $departament];
        }
        return ['message' => "У вас нет прав"];
    }
    public function showEmployee($userId){
        $user = Chief::where('user_id', $userId)->first() != null ?
        Chief::where('user_id', $userId)->with('departament','user')->first() :
        Employee::where('user_id', $userId)->with('departament','user')->first();
        $departaments = Departament::all();
        return ['user' => $user, 'departaments' => $departaments];
    }
    
}
