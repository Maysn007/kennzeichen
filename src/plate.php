<?php

namespace Maysn007\Kennzeichen;


$plates = array (
        'HA' => 'Hallein',
        'JO' => 'St. Johann im Pongau',
        'S' => 'Salzburg–Stadt',
        'SL' => 'Salzburg/Land',
        'TA' => 'Tamsweg',
        'ZE' => 'Zell am See'
);
class Plate
{
    private array $plates;

    public function __construct(array $plates)
    {
        $this->plates = $plates;
    }
   public function getProvince(string $search) : string{
        if(mb_strlen($search) > 2){
            $abr = subtr($search,0,2);
            return $this->
        }
   }
}