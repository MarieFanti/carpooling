<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Employee;

class HomeController extends Controller {
    public function index() {
        $employees = Employee::all();
        $this->render('home/index', ['employees' => $employees]);
    }
}