<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddTaskRequest;
use App\Http\Requests\DeleteTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\upEmployeeTaskRequest;
use App\Http\Resources\TaskInfo;
use App\Http\Resources\TaskResource;
use App\Http\Resources\updateTaskresource;
use App\Models\Chief;
use App\Models\Departament;
use App\Models\Employee;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskControler extends Controller
{
    public function addTask(AddTaskRequest $request)
    {
        $user = User::where('id',Auth::id())->first();
        if ($user->role == 'chief') {
            $chief = Chief::where('user_id', $user->id)->first();
            $employee = Employee::where('id', $request->employee_id)->first();
            $departament = Departament::where('chief_id', $chief->id)->first();
            // return $employee;
            if ($departament->id == $employee->departament_id) {
                Task::create([
                    'chief_id' => $chief->id,
                    'employee_id' => $employee->id, 
                    'name' => $request->name,
                    'description' => $request->description,
                    'deadline' => $request->deadline,
                    'status' => 'process',
                    'departament_id' => $employee->departament_id,
                ]);
                return response(['message'=>'Задача создана'],200);
            }
            return response(['message'=>'У вас нет прав'],422);
        }
        if($user->role == 'admin'){
            $employee = Employee::where('id', $request->employee_id)->first();
            $departament = Departament::where('id', $employee->departament_id)->first();
                Task::create([
                    'chief_id' => $departament->chief_id,
                    'employee_id' => $employee->id, 
                    'name' => $request->name,
                    'description' => $request->description,
                    'deadline' => $request->deadline,
                    'status' => 'process',
                    'departament_id' => $employee->departament_id,
                ]);
                return response(['message'=>'Задача создана'],200);
        }
        return response(['message'=>'У вас нет прав'],422);
    }
    
    public function delTask(DeleteTaskRequest $request)
    {
        $chief = Chief::where('user_id',Auth::id())->first();
        if ($chief) {
            $task = Task::where('id',$request->task_id)->first();
            if($task->chief_id == $chief->id){
                $task->delete();
                return response(['message'=>'Задача удалена'],200);
            }
            return response(['message'=>'Удаление задачи не доступно'],422);
        }
        if (Auth::user()->role == 'admin') {
            $task = Task::where('id',$request->task_id)->delete();
            return response(['message'=>'Задача удалена'],200);
        }
        return response(['message'=>'У вас нет прав'],422);
    }

    public function upTask(UpdateTaskRequest $request)
    {
        $chief = Chief::where('user_id',Auth::id())->first();
        if ($chief) {
        $task = Task::where('id', $request->task_id)->first();
            if ($task->chief_id == $chief->id) {
                $task->update([
                    'name' => $request->name,
                    'description' => $request->description,
                    'deadline' => $request->deadline,
                    'status' => $request->status,
                    'employee_id' => $request->employee_id,
                    'departament_id' => $request->departament_id,
                ]);
                return response(['message'=>'Задача обновлена'],200);
            }
            return response(['message'=>'Редактирование задачи не доступно'],422);
        }
        if (Auth::user()->role == 'admin') {
            $task = Task::where('id', $request->task_id)->first();
                $task->update([
                    'name' => $request->name,
                    'description' => $request->description,
                    'deadline' => $request->deadline,
                    'status' => $request->status,
                    'employee_id' => $request->employee_id,
                    'departament_id' => $request->departament_id,
                ]);
                return response(['message'=>'Задача обновлена'],200);
        }
        return response(['message'=>'У вас нет прав'],422);
    }

    public function upEmployeeTask(upEmployeeTaskRequest $request){
        $employee = Employee::where('user_id',Auth::id())->first();
        if ($employee) {
            $task = Task::where('id', $request->task_id)->first();
            // return $task;
            if ($task != null && $task->employee_id == $employee->id) {
                $task->update([
                    'status' => $request->status,
                ]);
                return response(['message'=>'Статус задачи обновлен'],200);
            }
            return response(['message'=>'Редактирование задачи не доступно'],422);
        }  
        return response(['message'=>'У вас нет прав'],422);  
    }

    public function showTasks($taskId){
        if ($taskId != 0) {
            $task = Task::where('id', $taskId)->with('user')->first();
            $employees = Employee::where('departament_id', $task->departament_id)->with('user')->get();
            return ['task' => $task, 'employees' => $employees];
        } else {
            $chief = Chief::where('user_id', Auth::id())->first();
            $employee = Employee::where('user_id', Auth::id())->first();
            if ($chief != null) {
                $departament = Departament::where('chief_id', $chief->id)->first();
                if ($departament == null) {
                    return ['message' => 'У вас нет прав'];
                }
                $tasks = Task::where('departament_id', $departament->id)->with('user')->get();
                $process = Task::where('departament_id', $departament->id)->with('user')
                ->orderBy('created_at','desc')->where('status', 'process')->get();
                $completed = Task::where('departament_id', $departament->id)->with('user')
                ->orderBy('created_at','desc')->where('status', 'completed')->get();
                if ($tasks == null) {
                    return ['message' => 'У вас нет прав'];
                }
                return ['tasks' => $tasks, 'process' => $process, 'completed' => $completed];
            }
            if ($employee != null) {
                $tasks = Task::where('departament_id', $employee->departament->id)->where('employee_id', $employee->id)->with('user')->get();
                $process = Task::where('departament_id',$employee->departament->id)->where('employee_id', $employee->id)->with('user')
                ->orderBy('created_at','desc')->where('status', 'process')->get();
                $completed = Task::where('departament_id',$employee->departament->id)->where('employee_id', $employee->id)->with('user')
                ->orderBy('created_at','desc')->where('status', 'completed')->get();
                return ['tasks' => $tasks, 'process' => $process, 'completed' => $completed];
            }
            if (Auth::user()->role == 'admin') {
                $process = Task::where('status', 'process')->orderBy('created_at','desc')->with('user')->get();
                $completed = Task::where('status', 'completed')->orderBy('created_at','desc')->with('user')->get();
                return ['process' => $process, 'completed' => $completed];
            }
            return ['message' => 'У вас нет прав'];
        }

    }

}