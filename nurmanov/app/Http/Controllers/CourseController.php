<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCourseRequest;
use App\Http\Requests\DeleteCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
// use App\Http\Resources\Employee;
use App\Models\Course;
use App\Models\Departament;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
     public function addCourse(AddCourseRequest $request)
    {
        $employee = Employee::where('user_id',Auth::id())->first();
        if ($employee != null) {
                Course::create([
                    'employee_id' => $employee->id,
                    'name' => $request->name,
                    'description' => $request->description,
                    'start_course' => $request->start_course,
                    'end_course' => $request->end_course,
                ]);
                return response(['message'=>'Курс создан'],200);
        }
        if (Auth::user()->role == 'admin') {
            $employee = Employee::where('user_id', $request->user_id)->first();
            // return $request;
            if ($employee != null) {
                Course::create([
                    'employee_id' => $employee->id,
                    'name' => $request->name,
                    'description' => $request->description,
                    'start_course' => $request->start_course,
                    'end_course' => $request->end_course,
                ]);
                return response(['message'=>'Курс создан'],200);
            }
            return response(['message'=>'Сотрудник не найден'],422);
        }
        return response(['message'=>'У вас нет прав'],422);
    }
    
    public function delCourse(DeleteCourseRequest $request)
    {
        $course = Course::where('id',$request->course_id)->first();
        if ($course) {
            $employee = Employee::where('user_id', Auth::id())->first();
            if(($employee != null && $course->employee_id == $employee->id)||(Auth::user()->role == 'admin')){
                $course->delete();
                return response(['message'=>'Курс удален'],200);
            }
            return response(['message'=>'Удаление курса не доступно'],422);
        }
        return response(['message'=>'Курс не найден'],422);
    }

    public function upCourse(UpdateCourseRequest $request)
    {
        $course = Course::where('id', $request->course_id)->first(); 
        if ($course) {
            $employee = Employee::where('user_id', Auth::id())->first();
            if (($employee != null && $course->employee_id == $employee->id)||(Auth::user()->role == 'admin')) {
                $course->update([
                    'name' => $request->name,
                    'description' => $request->description,
                    'start_course' => $request->start_course,
                    'end_course' => $request->end_course,
                ]);
                return response(['message'=>'Курс обновлен'],200);
            }
            return response(['message'=>'Редактирование курса не доступно'],422);
        }
        return response(['message'=>'Курс не найден'],422);
    }

    public function showCourse($courseId,$userId){
        if ($courseId != 0) {
            $course = Course::where('id', $courseId)->first();
            return ['course' => $course];
        }else{
            $user = User::where('id', Auth::id())->with('chief')->first();
            if (Auth::user()->role == 'chief') {
                $departament = Departament::where('chief_id', $user->chief->id)->first();
                // return $departament;
                $employees = Employee::where('departament_id', $departament->id)->with('courses')->withCount('courses')->get();
                return ['employees' => $employees];
            }
            if(Auth::user()->role == 'employee'){
                $employee = Employee::where('user_id', Auth::id())->first();
                $courses = Course::where('employee_id', $employee->id)->get();
                return ['courses' => $courses];
            }
            if (Auth::user()->role == 'admin') {
                $employee = Employee::where('user_id', $userId)->first();
                $courses = Course::where('employee_id', $employee->id)->get();
                return ['courses' => $courses];
            }
        }
    }
}
