<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    <h1>Hello World!</h1>

    <p>
        This is a test paragraph to test if everything is working
    </p>

    <div class="table-container">
        <h1>Customer List</h1>
        <table class="style-table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Customer Age</th>
                    <th>Customer Address</th>
                    <th>Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customerData as $custData)
                    <tr>
                        <td>{{$custData -> Person_Name}}</td>
                        <td>{{$custData -> Person_Age}}</td>
                        <td>{{$custData -> Person_Address}}</td>
                        <td>
                            <form action="{{route('customerDelete', $custData->PersonID)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="submit" value="Delete">
                            </form>
                            <br>
                            <form action="{{route('customerEdit',$custData->PersonID)}}" method="POST">
                                @csrf
                                @method('GET')
                                <input type="submit" value="Edit">
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    
    <form class="input-form" action="{{route('saveCustomer')}}" method="POST">
        @csrf
        <h2>Registration form</h2>
        <label>Customer Name</label><br>
        <input type="text" id="PersonName" name="PersonName">
        <br>
        <label>Customer Age</label><br>
        <input type= "number" id="PersonAge" name="PersonAge">
        <br>
        <label>Customer Address</label><br>
        <input type="text" id="PersonAddress" name="PersonAddress">
        <br><br>
        <input type="submit" value="submit">
    </form>
</body>
</html>