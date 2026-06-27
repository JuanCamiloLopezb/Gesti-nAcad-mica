<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\Profesor;
use App\Models\Materia;

class SistemaController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function estudiantes()
    {
        $estudiantes = Estudiante::all();
        return view('estudiantes', compact('estudiantes'));
    }

    public function crearEstudiante()
    {
        return view('crear_estudiante');
    }

    public function guardarEstudiante(Request $request) 
    {
        $estudiante = new Estudiante();
        $estudiante->nombre = $request->input('nombre');
        $estudiante->apellido = $request->input('apellido');
        $estudiante->correo = $request->input('correo');
        $estudiante->programa = $request->input('programa');
        $estudiante->save();
        
        return redirect('/estudiantes');
    }

    public function editarEstudiante($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return view('editar_estudiante', compact('estudiante'));
    }

    public function actualizarEstudiante(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->nombre = $request->input('nombre');
        $estudiante->apellido = $request->input('apellido');
        $estudiante->correo = $request->input('correo');
        $estudiante->programa = $request->input('programa');
        $estudiante->save();

        return redirect('/estudiantes');
    }

    public function eliminarEstudiante($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();
        return redirect('/estudiantes');
    }

    
    public function profesores()
    {
        $profesores = Profesor::all();
        return view('profesores', compact('profesores'));
    }

    public function crearProfesor()
    {
        return view('crear_profesor');
    }

    public function guardarProfesor(Request $request)
    {
        $profesor = new Profesor();
        $profesor->nombre = $request->input('nombre');
        $profesor->apellido = $request->input('apellido');
        $profesor->correo = $request->input('correo');
        $profesor->save();
        
        return redirect('/profesores');
    }

    public function editarProfesor($id)
    {
        $profesor = Profesor::findOrFail($id);
        return view('editar_profesor', compact('profesor'));
    }

    public function actualizarProfesor(Request $request, $id)
    {
        $profesor = Profesor::findOrFail($id);
        $profesor->nombre = $request->input('nombre');
        $profesor->apellido = $request->input('apellido');
        $profesor->correo = $request->input('correo');
        $profesor->save();

        return redirect('/profesores');
    }

    public function eliminarProfesor($id)
    {
        $profesor = Profesor::findOrFail($id);
        $profesor->delete();
        return redirect('/profesores');
    }

    
    public function materias()
    {
        $materias = Materia::all();
        return view('materias', compact('materias'));
    }

    public function crearMateria()
    {
        return view('crear_materia');
    }

    public function guardarMateria(Request $request)
    {
        $materia = new Materia();
        $materia->nombre = $request->input('nombre');
        $materia->creditos = $request->input('creditos');
        $materia->save();
        
        return redirect('/materias');
    }

    public function editarMateria($id)
    {
        $materia = Materia::findOrFail($id);
        return view('editar_materia', compact('materia'));
    }

    public function actualizarMateria(Request $request, $id)
    {
        $materia = Materia::findOrFail($id);
        $materia->nombre = $request->input('nombre');
        $materia->creditos = $request->input('creditos');
        $materia->save();

        return redirect('/materias');
    }

    public function eliminarMateria($id)
    {
        $materia = Materia::findOrFail($id);
        $materia->delete();
        return redirect('/materias');
    }
}