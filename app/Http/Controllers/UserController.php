<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function forfun()
    {
        $name = 'Mylin Jo Lura';
        $age = '32 years old';
        $address = 'Carlatan, City of San Fernando, La Union';
        $occupation = 'System Developer';
        $email = 'mylinjo.lura@lorma.edu';
        $hobbies = ['Coding', 'Playing Games', 'Reading Manga'];
        $skills = ['HTML', 'CSS', 'JavaScript', 'PHP'];
        $education = [
            ['Elementary', 'Lorma School', '2007'],
            ['High School', 'Lorma Special Science High', '2011'],
            ['College', 'Lorma Colleges', '2015']
        ];

        return view('forfun', compact('name', 'age', 'address', 'occupation', 'email', 'hobbies', 'skills', 'education'));
    }

    public function students_view()
    {
        return view('student');
    }

    public function example()
    {
        return view('example');
    }
    public function students_create()
    {
        return view('student.create');
    }
    public function students_edit()
    {
        return view('student.edit');
    }
    public function students_delete()
    {
        return view('student.delete');
    }
    public function students_update()
    {
        return view('student.update');
    }
}

