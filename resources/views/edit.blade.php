<!DOCTYPE html>
<html>
<head>
    <title>Edit Calculation</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 50px; }
        input { padding: 8px; margin: 5px; }
        button { padding: 10px 20px; cursor: pointer; background-color: orange; color: white; border: none; }
    </style>
</head>
<body>

    <h1>Edit Calculation</h1>

    <form action="/update-calculation/{{ $data->id }}" method="POST">
        
        @csrf
        @method('PUT') <p>දිග</p> 
        <input type="text" id="length" name="length" value="{{ $data->length }}" oninput="calculateArea()" required> 

        <br>
        <p>පළල</p> 
        <input type="text" id="width" name="width" value="{{ $data->width }}" oninput="calculateArea()" required>
        
        <br><br>
        <p>වර්ගඵලය: <span id="area_display">{{ $data->area }}</span></p> 
        
        <input type="hidden" id="area_input" name="area" value="{{ $data->area }}">

        <button type="submit">Update Data</button>
        
        <br><br>
        <a href="/">Cancel</a>

    </form>

    <script>
        const calculateArea = () => {
            let length = document.getElementById("length").value;
            let width = document.getElementById("width").value;
            if (length == '' || width == '' || isNaN(length) || isNaN(width)) return;
            const area = length * width;
            document.getElementById("area_display").innerText = area; 
            document.getElementById("area_input").value = area; 
        }
    </script>

</body>
</html>