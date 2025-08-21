<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombreCompleto' => 'required|max:100',
            'identificacion' => 'nullable|unique:clientes,identificacion|max:20',
            'telefono' => 'required|max:15',
            'correo' => 'required|email|unique:clientes,correo|max:80',
            'direccion' => 'nullable|max:150',
        ]);

        Cliente::create($validated);
        return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombreCompleto' => 'required|max:100',
            'identificacion' => 'nullable|unique:clientes,identificacion,' . $cliente->id . '|max:20',
            'telefono' => 'required|max:15',
            'correo' => 'required|email|unique:clientes,correo,' . $cliente->id . '|max:80',
            'direccion' => 'nullable|max:150',
        ]);

        $cliente->update($validated);
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente');
    }
}
