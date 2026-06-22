<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use Illuminate\Support\Facade\Validator;

class AuthorController extends Controller
{
    public function listar(){
        $autor = Author::all();
        if($autor->isEmpty()){
            $data = [
                'message' => 'Lista vacia',
                'status' => 404
            ];
            return response()-json($data, 404);
        }
        return  response()-json($autor, 200);
    }

    public function obtener($id){
        $autor = Author::find($id);

        if(!$autor){
            $data = [
                'message' => 'Autor no encontrado',
                'status' => 404
            ];
            return response()-json($data, 404);
        }

        $data = [
            'message' => $autor,
            'status' => 200
        ];

        return response()-json($data, 200);
    }

    public function crear(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required', 
            'email' =>'required|unique|email'
        ]);

        if($validator->fails()){
            $data = [
                'message' => 'Error en la validacion',
                'error' => $validator->errors(),
                'status' => 422
            ];

            return  response()-json($data, 422);
        }

        $autor = Author::create([
            'name' => $request->name,
            'email' => $request->email
        ]);

        if(!$autor){
            $data = [
                'message' => 'Error en el registro',
                'status' => 500
            ];
            return response()-json($data, 500);
        }

        $data = [
            'author' => $autor,
            'status' => 202
        ];

        return response()-json($data, 201);
    }

    public function actualizar(Request $request, $id){
        $autor = Author::find($id);

         if(!$autor){
            $data = [
                'message' => 'Autor no encontrado',
                'status' => 404
            ];
            return response()-json($data, 404);
        }

        $validator = Validator::make($request->all(),[
            'name' => 'required', 
            'email' =>'required|unique|email'
        ]);

        if($validator->fails()){
            $data = [
                'message' => 'Error en la validacion',
                'error' => $validator->errors(),
                'status' => 422
            ];

            return  response()-json($data, 422);
        }

        $autor->name = $request->name;
        $autor->email = $request->email;

        $autor->save();

        $data = [
            'author' => $autor,
            'status' => 200
        ];

        return  response()-json($data, 200);
    }

    public function eliminar($id){
        $autor = Author::find($id);

         if(!$autor){
            $data = [
                'message' => 'Autor no encontrado',
                'status' => 404
            ];
            return response()-json($data, 404);
        }

        $autor->delete();

        $data = [
            'message' => 'Autor eliminado',
            'status' => 200
        ];

        return response()-json($data, 200);
    }
}
