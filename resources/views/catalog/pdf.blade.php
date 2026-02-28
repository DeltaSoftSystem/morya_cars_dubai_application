<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog PDF</title>
    <style>
        /* Define your CSS styles for the PDF here */
        @page {
            margin: 0; /* Set the margin for the entire page */
            margin-top: 0;
            margin-right: 0;
            size: A4 landscape; /* Set the page size to landscape */
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .page {
            position: relative;
            page-break-after: always; /* Ensure each div.page starts on a new page */
        }

        .background-image {
            position: absolute;
            top: 0;
            left: 0;
            z-index: -10;
            width: 100vw; /* Make the image cover the entire viewport width */
            height: 100vh; /* Make the image cover the entire viewport height */
        }

        .car-container {
            width: 30%; /* Adjust width as needed */
            margin: 0.7%; /* Add spacing between car containers */
            float: left;
            box-sizing: border-box;
            border: 1px solid #ccc;
            padding: 10px;
            backdrop-filter: blur(2px) saturate(64%);
            -webkit-backdrop-filter: blur(2px) saturate(64%);
            background-color: rgba(12, 12, 12, 0.48);
            border-radius: 12px;
            border: 1px solid rgba(209, 213, 219, 0.3);
        }

        .car-details {
            margin-bottom: 40px;
            color: white;
            text-align: center;
        }

        .car-details h2 {
            color: gold;
        }

        .car-images {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* Center align images */
        }

        .car-images img {
            width: 161px;
            height: auto;
            margin-bottom: 10px;
            border-radius: 5px;
            margin-right: 5px;
        }

        .price {
            text-align: center;
            font-weight: bold;
            color: gold;
            margin-top: -20px;
        }
    </style>
</head>
<body>
      <!-- Include the static PDF -->
<div class="page">    
<img src="{{ public_path('catalog/1.jpg') }}" alt="Page 1" style="width:100%;">
</div>
<div class="page">    
<img src="{{ public_path('catalog/2.jpg') }}" alt="Page 1" style="width:100%;">
</div>
<div class="page">    
<img src="{{ public_path('catalog/3.jpg') }}" alt="Page 1" style="width:100%;">
</div>
<div class="page">    
<img src="{{ public_path('catalog/4.jpg') }}" alt="Page 1" style="width:100%;">
</div>
<div class="page">    
<img src="{{ public_path('catalog/5.jpg') }}" alt="Page 1" style="width:100%;">
</div>
<div class="page">    
<img src="{{ public_path('catalog/6.jpg') }}" alt="Page 1" style="width:100%;">
</div>

@foreach($carsData as $index => $carData)
    @if($index % 3 == 0)
        <div class="page">
            <img class="background-image" src="{{ public_path('dist/img/catalog_bg.jpg') }}" alt="Background Image">
            <div style="margin-top:150px"></div>
    @endif

    <div class="car-container">
        <div class="car">
            <div class="car-details">
                <h2>{{ $carData['car']->brand }}</h2>
                <p>Model: {{ $carData['car']->model }} {{$carData['car']->variant}}</p>
                <table style="width:100%">
                    <tr>
                        <td style="border-right:solid 1px grey;">Year: {{$carData['car']->regDate ? \Carbon\Carbon::parse($carData['car']->regDate)->format('Y') : ''}}</td>
                        <td style="border-right:solid 1px grey;">KM: {{$carData['car']->usedKm}}</td>
                        <td style="border-right:solid 1px grey;">Fuel: {{ucwords($carData['car']->fuelType)}}</td>
                        <td>Owner: {{$carData['car']->noOfOwner}}</td>

                    </tr>
                </table>
            </div>
            <div class="car-images">
                @foreach($carData['images'] as $image)
                    <img src="{{ public_path('upload/car_images/' . $image->images) }}" alt="Car Image">
                @endforeach
            </div>
            <div class="price">
                <span style="font-family: DejaVu Sans; sans-serif;">&#8377;</span> {{$carData['price']->sellingPrice}}
            </div>
        </div>
    </div>

    @if(($index + 1) % 3 == 0 || $loop->last)
        @if (!$loop->last)
            </div> <!-- Close the page -->
        @endif
    @endif
@endforeach


</body>
</html>
