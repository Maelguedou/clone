<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal</title>
</head>
<body>
    <table>
        <tr>
            <th>Meal's Name</th>
            <th>Link</th>
        </tr>
        @foreach ($meals as $meal )
            <tr>
                <td>{{ $meal->name}}</td>
                <td>
                    <a href="{{ route('create', ['from_id' => $meal->id]) }}">copy</a>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>