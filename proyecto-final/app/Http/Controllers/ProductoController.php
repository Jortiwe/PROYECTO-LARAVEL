<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Faker\Factory as Faker;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProductoController extends Controller
{
    // Mostrar la página inicial con botón para generar productos
    public function index()
    {
        return view('index');
    }

    // Generar 50 productos aleatorios con Faker
    public function generar()
    {
        $faker = Faker::create();

        // Opcional: limpiar tabla antes de generar
        Producto::truncate();

        for ($i = 0; $i < 50; $i++) {
            Producto::create([
                'nombre' => $faker->word() . ' ' . $faker->word(),
                'precio' => $faker->randomFloat(2, 10, 500),
                'stock' => $faker->numberBetween(1, 100)
            ]);
        }

        $productos = Producto::latest()->get();
        return view('lista', compact('productos'));
    }

    // Mostrar detalles de un producto
    public function mostrar($id)
    {
        $producto = Producto::findOrFail($id);
        return view('mostrar', compact('producto'));
    }

    // Generar QR que redirige a la página de detalle del producto
    public function qr($id)
    {
        $url = route('producto.mostrar', $id);
        $qr = QrCode::size(200)->generate($url);

        return view('qr', compact('qr'));
    }
    public function lista()
    {
        $productos = Producto::orderBy('id', 'desc')->get();
        return view('lista', compact('productos'));
    }

    // Mostrar formulario para crear nuevo producto
    public function crear()
    {
        return view('crear');
    }

    // Guardar nuevo producto
    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Producto::create($request->all());

        return redirect()->route('producto.lista')->with('success', 'Producto creado correctamente');
    }

    // Mostrar formulario para editar producto
    public function editar($id)
    {
        $producto = Producto::findOrFail($id);
        return view('editar', compact('producto'));
    }

    // Actualizar producto
    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $producto = Producto::findOrFail($id);
        $producto->update($request->all());

        return redirect()->route('producto.lista')->with('success', 'Producto actualizado correctamente');
    }

    // Eliminar producto
    public function eliminar($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('producto.lista')->with('success', 'Producto eliminado correctamente');
    }
}



