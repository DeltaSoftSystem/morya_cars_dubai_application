<!DOCTYPE html>
 
<html>
 
<head>
 
    <title>Car Document</title>
 
</head>
 
<body>
      @foreach($store as $key => $value)
           <img src="{{ public_path('upload/car_documents/').$value['documents'] }}" class="img-fluid img-rounded" style="width: 100%; height: 100%;">
      @endforeach

</body>
 
</html>