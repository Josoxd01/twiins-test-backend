<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Exception;

class EmployeeController extends Controller
{
    public function selectAll(Request $request)
    {
        try {
            $employees = Employee::all();
            $employees->load('relatives');

            return response()->json(['status' => true, 'data' => $employees], 200);
        } catch (Exception $e) {
            Log::error('EmployeeController@selectAll: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al listar empleados',
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function newEmploye(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'full_name'  => 'required|string|max:250',
                'email'      => 'required|email|max:150|unique:employees,email',
                'job'        => 'required|string|max:150',
                'entry_date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
            }

            Employee::create($request->only(['full_name', 'email', 'job', 'entry_date']));

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Empleado creado correctamente'], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('EmployeeController@newEmploye: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al crear empleado',
                'line' => $e->getLine()
            ], 500);
        }
    }
    public function selectEmploye($id)
    {
        try {
            $employee = Employee::find($id);
            $employee->load('relatives');
            if (!$employee) {
                return response()->json(['status' => false, 'message' => 'Empleado no encontrado'], 404);
            }

            return response()->json(['status' => true, 'data' => $employee], 200);
        } catch (Exception $e) {
            Log::error('EmployeeController@selectEmploye: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al obtener empleado',
                'line' => $e->getLine()
            ], 500);
        }
    }
    public function updateEmploye(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $employee = Employee::find($id);
            if (!$employee) {
                return response()->json(['status' => false, 'message' => 'Empleado no encontrado'], 404);
            }
            $validator = Validator::make($request->all(), [
                'full_name'  => 'sometimes|required|string|max:250',
                'email'      => 'sometimes|required|email|max:150|unique:employees,email,' . $id,
                'job'        => 'sometimes|required|string|max:150',
                'entry_date' => 'sometimes|required|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
            }

            $employee->update($request->only(['full_name', 'email', 'job', 'entry_date']));

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Empleado actualizado correctamente'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('EmployeeController@updateEmploye: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al actualizar empleado',
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function deleteEmploye($id)
    {
        DB::beginTransaction();
        try {
            $employee = Employee::find($id);

            if (!$employee) {
                return response()->json(['status' => false, 'message' => 'Empleado no encontrado'], 404);
            }

            $employee->delete();

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Empleado eliminado correctamente'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('EmployeeController@deleteEmploye: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al eliminar empleado',
                'line' => $e->getLine()
            ], 500);
        }
    }
}
