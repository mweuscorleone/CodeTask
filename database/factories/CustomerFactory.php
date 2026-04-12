<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    { $tanzania = [
                        'Dar es Salaam' => ['Ilala','Kinondoni','Temeke','Ubungo','Kigamboni'],

                        'Arusha' => ['Arusha City','Arumeru','Karatu','Longido','Monduli','Ngorongoro'],

                        'Dodoma' => ['Dodoma City','Bahi','Chamwino','Chemba','Kondoa','Kongwa','Mpwapwa'],

                        'Mwanza' => ['Ilemela','Nyamagana','Sengerema','Magu','Misungwi','Ukerewe','Kwimba'],

                        'Mbeya' => ['Mbeya City','Chunya','Kyela','Mbarali','Rungwe','Busokelo'],

                        'Morogoro' => ['Morogoro Urban','Morogoro Rural','Kilosa','Kilombero','Ulanga','Mvomero','Malinyi','Gairo'],

                        'Tanga' => ['Tanga City','Muheza','Pangani','Korogwe','Handeni','Kilindi','Lushoto','Mkinga'],

                        'Kilimanjaro' => ['Moshi Urban','Moshi Rural','Hai','Siha','Rombo','Mwanga','Same'],

                        'Tabora' => ['Tabora Urban','Tabora Rural','Igunga','Nzega','Sikonge','Urambo','Kaliua'],

                        'Kagera' => ['Bukoba Urban','Bukoba Rural','Muleba','Karagwe','Kyerwa','Ngara','Biharamulo','Missenyi'],

                        'Singida' => ['Singida Urban','Singida Rural','Ikungi','Manyoni','Mkalama','Iramba'],

                        'Shinyanga' => ['Shinyanga Urban','Shinyanga Rural','Kahama','Kishapu'],

                        'Geita' => ['Geita','Bukombe','Chato','Mbogwe','Nyang’hwale'],

                        'Simiyu' => ['Bariadi','Busega','Itilima','Maswa','Meatu'],

                        'Njombe' => ['Njombe Urban','Njombe Rural','Ludewa','Makambako','Wanging’ombe'],

                        'Iringa' => ['Iringa Urban','Iringa Rural','Kilolo','Mufindi'],

                        'Ruvuma' => ['Songea Urban','Songea Rural','Mbinga','Nyasa','Tunduru','Namtumbo'],

                        'Lindi' => ['Lindi Urban','Lindi Rural','Kilwa','Liwale','Nachingwea','Ruangwa'],

                        'Mtwara' => ['Mtwara Urban','Mtwara Rural','Masasi','Nanyumbu','Newala','Tandahimba'],

                        'Katavi' => ['Mpanda Urban','Mpanda Rural','Mlele'],

                        'Rukwa' => ['Sumbawanga Urban','Sumbawanga Rural','Nkasi','Kalambo'],

                        'Songwe' => ['Songwe','Ileje','Mbozi','Momba'],

                        'Manyara' => ['Babati Urban','Babati Rural','Hanang','Kiteto','Simanjiro'],

                        'Pwani' => ['Kibaha Urban','Kibaha Rural','Bagamoyo','Kisarawe','Mkuranga','Rufiji','Mafia']
                        ];
        $region = fake()->randomElement(array_keys($tanzania));
        $district = fake()->randomElement($tanzania[$region]);

        return [
            'name' => fake()->name(),
            'location' => $region . ' ' . $district,
            'phone' => fake()->phoneNumber()

        ];
    }
}
