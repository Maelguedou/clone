<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create Meal</title>
</head>
<body>
    <form action="{{ route('create') }}" method="post">
        @csrf
        <label for="Menu">Menu</label><br>
        <select name="menu_id" id="menu_id">
            @foreach ($menus as $id => $name)
                <option value="{{ $id }}" @if(old('menu_id',$meal?->menu)==$id) selected @endif>{{ $name }}</option>
            @endforeach
        </select><br><br>

        @error('menu_id')
            <div>{{ $message }}</div>
        @enderror 

        <label for="Name">Name</label><br>
        <input type="text" name="name" value="{{ old('name',$meal?->name) }}"><br><br>

        @error('name')
            <div>{{ $message }}</div>
        @enderror

        <label for="Price">Price</label><br>
        <input type="text" name="price"  value="{{ old('price', $meal?->price ?? 10.00) }}"><br><br>

        @error('price')
            <div>{{ $message }}</div>
        @enderror

        <div>
            <h2>Ingredients</h2>
            @foreach ($ingredients as $id => $name)
                <div>
                    <input type="checkbox" name="ingredients[]" value="{{ $id }}" id="ingredient-{{ $id }}" @if(in_array($id,old('ingredients',$meal ? $meal->ingredient->pluck('id')->toArray():[]))) checked @endif>
                    <label for="ingredient-{{ $id }}">{{ $name }}</label>
                </div>
            @endforeach
        </div>
  

        <button type="submit">Create</button>
    </form>
</body>
</html>