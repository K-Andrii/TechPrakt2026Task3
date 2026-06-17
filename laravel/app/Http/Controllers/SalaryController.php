<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        return response()->json(Salary::all());
    }

    public function store(Request $request)
    {
        try {
            $salary = new \App\Models\Salary();
            $salary->employee_name = $request->input('employee_name');
            $salary->amount = $request->input('amount');
            $salary->paid_at = $request->input('paid_at');
            $salary->save();

            return response()->json($salary, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(Salary $salary)
    {
        return response()->json($salary);
    }

    public function update(Request $request, Salary $salary)
    {
        $data = $request->validate([
            'employee_name' => 'string',
            'amount' => 'numeric',
            'paid_at' => 'date',
        ]);
        $salary->update($data);
        return response()->json($salary);
    }

    public function destroy(Salary $salary)
    {
        $salary->delete();
        return response()->json(null, 204);
    }
}
