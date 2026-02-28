<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Moryacars.in | Catalog</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="//cdn.datatables.net/2.0.2/css/dataTables.dataTables.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/singleStyle.css') }}" rel="stylesheet">
    <style>
        .custom-checkbox {
            transform: scale(1.5); /* Adjust the scale factor as needed */
            position: absolute;
            top: 8px; 
            right: 15px;
            box-shadow: 0px 0px 5px black;
        }
    </style>
</head>
<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="container-fluid col-12 col-sm-10">
        <div class="container pt-2">
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col">
                            Select Images For Catalog   
                        </div>
                        <div class="col text-right">
                            <button class="btn btn-sm btn-outline-warning clear-selection-btn">&#x2718; Clear Selection</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table id="myTable" class="table table-sm table-striped table-bordered">
                        <thead class="text-warning">
                            <tr>
                                <td>SR No</td>
                                <td>Brand</td>
                                <td>Model</td>
                                <td>Variant</td>
                                <td>Reg No.</td>
                                <td>Color</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cars as $key => $car)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $car->brand }}</td>
                                <td>{{ $car->model }}</td>
                                <td>{{ $car->variant }}</td>
                                <td>{{ $car->regNo }}</td>
                                <td>{{ $car->color }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-xs btn-success" data-carid="{{ $car->id }}" onclick="openShowcaseImageModal('{{ $car->id }}')" >Add Img</button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
                <div class="card-footer">
                    <div class="text-right">
                        <button id="createCatalogBtn" class="btn btn-warning" onclick="createCatalog()">Create Catalog</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <form id="pdfForm" action="{{ route('catalog.generatepdf') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="selectedImages" id="selectedImagesInput">
</form>

<p><br></p>

    <div id="showcaseImageModal" class="modal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="container">
                    <div class="modal-header">
                        <h2 class="modal-title">Select Showcase Images</h2>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div id="showcaseImageGallery">
                        <!-- Showcase Image Gallery for Selected Car -->
                    </div>
                    <div class="text-center m-4">
                        <div id="imageCount" class="text-center"></div>
                        <button onclick="selectShowcaseImages()" class="btn btn-lg btn-warning">Select</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="currentCarId"> <!-- Hidden input field to store current car ID -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/js/bootstrap-select.min.js"></script>
    <script src="//cdn.datatables.net/2.0.2/js/dataTables.min.js"></script>

    <script>
        var selectedShowcaseImages = [];

        function openShowcaseImageModal(carId) {
            // Example AJAX call to fetch showcase images for the selected car ID
            $.ajax({
                url: 'catalog/cars/' + carId + '/showcase-images',
                type: 'GET',
                success: function(response) {
                    // Populate the showcase image gallery with images fetched from the server
                    var showcaseImageGallery = document.getElementById('showcaseImageGallery');
                    showcaseImageGallery.innerHTML = response;
                    
                    // Check previously selected checkboxes for this model
                    var storedSelectedImages = sessionStorage.getItem('selectedShowcaseImages_' + carId);
                    if (storedSelectedImages) {
                        var selectedImages = JSON.parse(storedSelectedImages);
                        selectedImages.forEach(function(imageId) {
                            $('input[type="checkbox"][name="showcase_image"][value="' + imageId + '"]').prop('checked', true);
                        });
                    }
                    
                    // Update the checkbox count
                    updateCheckboxCount();

                    var storedSelectedImages = sessionStorage.getItem('selectedShowcaseImages_' + carId);
                    if (storedSelectedImages) {
                        var selectedImages = JSON.parse(storedSelectedImages);
                        if (selectedImages.length === 4) {
                            $('button[data-carid="' + carId + '"]').removeClass('btn-success').addClass('btn-warning');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });

            // Store the current car ID in the hidden input field
            $('input[name="currentCarId"]').val(carId);

            // Show the modal
            $('#showcaseImageModal').modal('show');
        }

        function selectShowcaseImages() {
            // Reset the selected images array
            selectedShowcaseImages = [];

            // Get all checked images
            $('#showcaseImageGallery input[name="showcase_image"]:checked').each(function() {
                selectedShowcaseImages.push($(this).val());
            });

            // Validate the number of selected images
            if (selectedShowcaseImages.length !== 4) {
                alert('Please select exactly four showcase images.');
                return;
            }

            // Get the car ID from the hidden input field
            var carId = $('input[name="currentCarId"]').val();
            
            // Store the selected images for this model in session
            sessionStorage.setItem('selectedShowcaseImages_' + carId, JSON.stringify(selectedShowcaseImages));

             // Change the color of the "Add Img" button to green
        
         $('button[data-carid="' + carId + '"]').removeClass('btn-success').addClass('btn-warning');
          $('button[data-carid="' + carId + '"]').text('Added');


            // Close the modal
            $('#showcaseImageModal').modal('hide');
        }

        function updateCheckboxCount() {
            var count = $('#showcaseImageGallery input[name="showcase_image"]:checked').length;
            $('#imageCount').text('Selected images: ' + count);
        }

        // Event listener for checkbox change
        $(document).ready(function() {
            // Update count when checkbox state changes
            $(document).on('change', '#showcaseImageGallery input[name="showcase_image"]', function() {
                updateCheckboxCount();
            });
        });

        $('.btn-success').each(function() {
                var carId = $(this).data('carid');
                var storedSelectedImages = sessionStorage.getItem('selectedShowcaseImages_' + carId);
                if (storedSelectedImages) {
                    var selectedImages = JSON.parse(storedSelectedImages);
                    if (selectedImages.length === 4) {
                        $(this).removeClass('btn-success').addClass('btn-warning');
                        $(this).text('Added');
                    }
                }
            });

function createCatalog() {
    var selectedImages = {};

    // Loop through each page
    $('#myTable').DataTable().$('tr', {
        'filter': 'applied'
    }).each(function(index, row) {
        var $row = $(row);
        var carId = $row.find('button').data('carid');

        // Check if the row's button is marked as selected
        if ($row.find('button').hasClass('btn-warning')) {
            var storedSelectedImages = sessionStorage.getItem('selectedShowcaseImages_' + carId);
            if (storedSelectedImages) {
                selectedImages[carId] = JSON.parse(storedSelectedImages);
            }
        }
    });

    // Convert the selected images data to JSON string
    var selectedImagesJson = JSON.stringify(selectedImages);

    // Populate the hidden input field with JSON string
    $('#selectedImagesInput').val(selectedImagesJson);

    // Submit the form
    $('#pdfForm').submit();
}

$(document).ready(function() {
        // Event delegation for the "Clear Selection" button
        $(document).on('click', '.clear-selection-btn', function() {
            // Loop through all DataTable rows
            $('#myTable').DataTable().$('tr').each(function(index, row) {
                var $row = $(row);
                var carId = $row.find('button').data('carid');

                // Remove session data for the current car ID
                sessionStorage.removeItem('selectedShowcaseImages_' + carId);

                // Uncheck checkboxes and change button text and class
                $row.find('input[type="checkbox"]').prop('checked', false);
                $row.find('button').text('Add Image').removeClass('btn-warning').addClass('btn-success');
            });
        });
    });

        let table = new DataTable('#myTable');
    </script>
</body>
</html>
