<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <form class="input-form" action="{{route('saveEdits', $customerDetail->PersonID)}}" method="POST">
        <h2>Edit details form</h2>
        @csrf
        @method('PUT')
        <label>Customer Name</label><br>
        <input type="text" id="PersonName" name="PersonName" value="{{$customerDetail->Person_Name}}">
        <br>
        <label>Customer Age</label><br>
        <input type= "number" id="PersonAge" name="PersonAge" value="{{$customerDetail->Person_Age}}">
        <br>
        <label>Customer Address</label><br>
        <input type="text" id="PersonAddress" name="PersonAddress" value="{{$customerDetail->Person_Address}}">
        <br><br>
        <input type="submit" value="submit">
    </form>
</body>
</html>