<?php
use App\Models\cars_trig;
use Illuminate\Support\Facades\Storage;

if(!function_exists('brand_list')){
	function brand_list(){
		// $brand = array(
		// 	'Audi'          => 'Audi',
		// 	'BMW'           => 'BMW',
		// 	'Mercedes Benz' => 'Mercedes Benz',
		// 	'Bentley'        => 'Bentley',
		// 	'Land Rover'    => 'Land Rover',
		// 	'Rolls Royce'  	=> 'Roll Royce',
		// 	'Jaguar'        => 'Jaguar',
		// 	'Aston Martin'  => 'Aston Martin',
		// 	'Tesla'			=> 'Tesla',
		// 	'Jeep'			=> 'Jeep',
		// 	"Toyota"		=> 'Toyota',
		// 	"Honda"			=> 'Honda',
		// 	'Lexus'			=> 'Lexus',
		// 	'Hyundai'		=> 'Hyundai',
		// 	'VolksWagen'	=> 'VolksWagen',
		// 	'Dodge'			=> 'Dodge',
		// );

        if (!Storage::exists('brand_list.json')) {
            Storage::put('brand_list.json', json_encode([], JSON_PRETTY_PRINT));
        }

        return json_decode(Storage::get('brand_list.json'), true);
	}

}

if(!function_exists('fuel_type')){
	function fuel_type(){
		 $type = array(
			'petrol' => 'Petrol',
			'diesel' => 'Diesel',
			'ev' => 'EV'
		);

		return $type;
	}
}


if(!function_exists('cars_trig')){
	function cars_trig($car_id,$user_id,$action){
		$cars_trig=new cars_trig();
		$cars_trig->car_id=$car_id;
		$cars_trig->user_id=$user_id;
		$cars_trig->action=$action;
		$cars_trig->save();
	}
}



if(!function_exists('add_branch')){
    function add_branch($name){
        $brands = brand_list();
        $name = trim($name);


        foreach ($brands as $brand) {
            if (strtolower($brand['name']) === strtolower($name)) {
                throw new Exception("Brand already exists.");
            }
        }

          $newId = count($brands)
            ? max(array_column($brands, 'id')) + 1
            : 1;

        $brands[] = [
            'id' => $newId,
            'name' => $name
        ];

        Storage::put('brand_list.json', json_encode($brands, JSON_PRETTY_PRINT), LOCK_EX);
    }
}

if(!function_exists('update_branch')){
    function update_branch($id, $newName){
        $brands = brand_list();
        $newName = trim($newName);

        foreach ($brands as $brand) {
            if (
                strtolower($brand['name']) === strtolower($newName)
                && $brand['id'] != $id
            ) {
                throw new Exception("Brand name already exists.");
            }
        }

        foreach ($brands as &$brand) {
            if ($brand['id'] == $id) {
                $brand['name'] = $newName;

                Storage::put('brand_list.json', json_encode($brands, JSON_PRETTY_PRINT), LOCK_EX);
                return;
            }
        }

        throw new Exception("Brand not found.");
    }
}

if(!function_exists('delete_branch')){
    function delete_branch($id)
{
    $brands = brand_list();

    $brandFound = false;

    foreach ($brands as $key => $brand) {
        if ($brand['id'] == $id) {
            unset($brands[$key]);
            $brandFound = true;
            break;
        }
    }

    if (!$brandFound) {
        throw new Exception("Brand not found.");
    }

    Storage::put(
        'brands.json',
        json_encode(array_values($brands), JSON_PRETTY_PRINT),
        LOCK_EX
    );
}
}

