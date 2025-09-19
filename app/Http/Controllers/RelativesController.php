<?php

namespace App\Http\Controllers;

use App\Models\Relatives;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Exception;

class RelativesController extends Controller
{

    public function selectAll(Request $request)
    {
        try {
            $relatives = Relatives::all();
            return response()->json(['status' => true, 'data' => $relatives], 200);
        } catch (Exception $e) {
            Log::error('RelativesController@selectAll: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al listar familiares',
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function newRelative(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'employee_id' => 'required|integer|exists:employees,id',
                'name'        => 'required|string|max:250',
                'relationship'=> 'required|string|max:100',
                'birth_date'  => 'required|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
            }

            Relatives::create($request->only(['employee_id', 'name', 'relationship', 'birth_date']));

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Familiar creado correctamente'], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('RelativesController@newRelative: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al crear familiar',
                'line' => $e->getLine()
            ], 500);
        }
    }


    public function selectRelative($id)
    {
        try {
            $relative = Relatives::find($id);

            if (!$relative) {
                return response()->json(['status' => false, 'message' => 'Familiar no encontrado'], 404);
            }

            return response()->json(['status' => true, 'data' => $relative], 200);
        } catch (Exception $e) {
            Log::error('RelativesController@selectRelative: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al obtener familiar',
                'line' => $e->getLine()
            ], 500);
        }
    }


    public function updateRelative(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $relative = Relatives::find($id);
            if (!$relative) {
                return response()->json(['status' => false, 'message' => 'Familiar no encontrado'], 404);
            }

            $validator = Validator::make($request->all(), [
                'employee_id' => 'sometimes|required|integer|exists:employees,id',
                'name'        => 'sometimes|required|string|max:250',
                'relationship'=> 'sometimes|required|string|max:100',
                'birth_date'  => 'sometimes|required|date',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
            }

            $relative->update($request->only(['employee_id', 'name', 'relationship', 'birth_date']));

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Familiar actualizado correctamente'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('RelativesController@updateRelative: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al actualizar familiar',
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function deleteRelative($id)
    {
        DB::beginTransaction();
        try {
            $relative = Relatives::find($id);

            if (!$relative) {
                return response()->json(['status' => false, 'message' => 'Familiar no encontrado'], 404);
            }

            $relative->delete();

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Familiar eliminado correctamente'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('RelativesController@deleteRelative: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Error al eliminar familiar',
                'line' => $e->getLine()
            ], 500);
        }
    }
}
