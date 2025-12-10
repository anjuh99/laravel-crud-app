<!DOCTYPE html>
<html>
<head>
    <title>Laravel App</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 50px; }
        input { padding: 8px; margin: 5px; }
        button { padding: 10px 20px; cursor: pointer; background-color: #4CAF50; color: white; border: none; }
        .success-msg { color: green; font-weight: bold; background: #dff0d8; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>Laravel CRUD App</h1>

    @if(session('success'))
        <p class="success-msg">{{ session('success') }}</p>
    @endif

    <form action="/save-calculation" method="POST">
        
        @csrf 

        <p>දිග</p> 
        <input type="text" id="length" name="length" oninput="calculateArea()" required> 

        <br>
        <p>පළල</p> 
        <input type="text" id="width" name="width" oninput="calculateArea()" required>
        
        <br><br>
        <p>වර්ගඵලය: <span id="area_display">0</span></p> 
        
        <input type="hidden" id="area_input" name="area">

        <button type="submit">Save Data</button>

    </form>

    <hr>
    <h2>පැරණි ගණනය කිරීම් (Laravel Style)</h2>

    <table border="1" cellpadding="10" style="width: 50%; margin: 0 auto; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>දිග</th>
                <th>පළල</th>
                <th>වර්ගඵලය</th>
                <th>දිනය</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calculations as $data)
                <tr>
                    <td>{{ $data->id }}</td>
                    <td>{{ $data->length }}</td>
                    <td>{{ $data->width }}</td>
                    <td>{{ $data->area }}</td>
                    <td>{{ $data->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="/edit-calculation/{{ $data->id }}" style="color: blue; margin-right: 10px;">Edit</a>

                        <form ... > ... </form>
                    </td>
                    <td>
                        <form action="/delete-calculation/{{ $data->id }}" method="POST">
                            
                            @csrf  @method('DELETE') <button type="submit" style="background: red;" onclick="return confirm('Sure ද?');">Delete</button>
                        
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
    </table>

    <script>
        const calculateArea = () => {
            let length = document.getElementById("length").value;
            let width = document.getElementById("width").value;

            if (length == '' || width == '' || isNaN(length) || isNaN(width)) {
                document.getElementById("area_display").innerText = "0"; 
                document.getElementById("area_input").value = "0";
                return;
            } 

            const area = length * width;
            document.getElementById("area_display").innerText = area; 
            document.getElementById("area_input").value = area; 
        }
    </script>

</body>
</html>