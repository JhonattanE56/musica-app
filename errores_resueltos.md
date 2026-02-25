# Error 1:

En el método **index** no se puede llamar al método **paginate** dentro de una collectión devuelta por all() .

La solución es usar otra sintaxis para la query:

```php
public function index()
        {
            $albums = Albums::paginate(10)
            return view('albums.index', compact('albums'));
        }
```

# Error 2:

El método **update** no está validando correctamente las condiciones de acceso al método.

Actualmente, la validación es:

- Si el ID del Usuario logeado es DISTINTO al Usuario propietario del Album
O
- Si el usuario logeado es admin

Esta condición erronea hace los administradores no puedan editar.

La condición correcta refleja ambos criterios, el usuario autenticado Y si NO es administrador

```php
public function update(Request $request, Album $album)
    {
        if (auth()->id() !== $album->user_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $album->update($request->validated());

        return redirect()->route('albums.show', $album)
            ->with('success', 'Álbum actualizado.');
    }
```

# Error 3:

En el método **show** no estamos pasando la variable $reviews a la vista

La solución es añadir la variable al método compact

```php
public function show(Album $album)
    {
        $reviews = $album->reviews()->orderBy('created_at', 'desc')->get();
        return view('albums.show', compact('album', 'reviews'));
    }
```
