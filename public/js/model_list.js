$(document).ready(function() {
      var brand="";  
        $('#brand').change(function(){
            brand=$(this).val();
            $.ajax({
            type: 'get',
            url: '/admin/getbrand',
            data: {brand:brand},
            dataType: 'json',
            success: function (data) {
               //$('#model').find('option').remove().end().append('<option value="whatever">Select Model</option>').val('whatever');
               $('#model').empty();
               $('#model').append(`<option value="">Select Model</option>`);
                $.each(data, function(key, value) {

                   $('#model').append(`<option value="${value.model}">${value.model}</option>`);
                });
              localStorage.setItem('brand', brand);
            },
        });
        });
   brand=localStorage.getItem('brand');
   if(brand!="")
   {
      
      $.ajax({
            type: 'get',
            url: '/admin/getbrand',
            data: {brand:brand},
            dataType: 'json',
            success: function (data) {
               
                $.each(data, function(key, value) {
                   $('#model').append(`<option value="${value.model}">${value.model}</option>`);
                });
              
            },
        });

   }
      

});
