<?php
namespace Modules\FinanceAccounting\Services;
class NumberToWordsService {
    public function convert(int $number): string {
        if ($number === 0) return 'Zero';
        $parts=[];
        foreach ([1000000000=>'Billion',1000000=>'Million',1000=>'Thousand',1=>''] as $unit=>$label) {
            $group=intdiv($number,$unit); $number %= $unit;
            if ($group) $parts[]=trim($this->underThousand($group).' '.$label);
        }
        return implode(' ',$parts);
    }
    private function underThousand(int $n): string {
        $small=['Zero','One','Two','Three','Four','Five','Six','Seven','Eight','Nine','Ten','Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'];
        $tens=['','','Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety']; $parts=[];
        if ($n>=100) { $parts[]=$small[intdiv($n,100)].' Hundred'; $n%=100; }
        if ($n>=20) { $parts[]=$tens[intdiv($n,10)]; $n%=10; }
        if ($n>0) $parts[]=$small[$n];
        return implode(' ',$parts);
    }
}
