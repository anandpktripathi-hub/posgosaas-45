<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomerExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    // public function collection()
    // {
    //     // $data = Customer::get();
    //        $data = Customer::where('created_by',\Auth::user()->id)->get();

    //     foreach ($data as $k => $Customer) {
    //         unset($Customer->created_by,$Customer->updated_at, $Customer->created_at);

    //     }

    //     return $data;
    // }
    public function collection()
    {
        $data = Customer::where('created_by', \Auth::user()->id)->get();

        // Map the data to an array and filter out any empty entries
        $filteredData = $data->map(function ($customer) {
            return [
                'ID' => $customer->id,
                'Name' => $customer->name,
                'Email' => $customer->email,
                'phone_number' => $customer->phone_number,
                'address' => $customer->address,
                'city' => $customer->city,
                'state' => $customer->state,
                'country' => $customer->country,
                'zipcode' => $customer->zipcode,
                'is_active' => $customer->is_active,
            ];
        })->filter(function ($item) {
            return !empty(array_filter($item)); // Remove empty rows
        });

        return $filteredData;
    }

    public function headings(): array
    {
        return [
            "ID",
            "Name",
            "Email",
            "phone_number",
            "address",
            "city",
            "state",
            "country",
            "zipcode",
            "is_active",
        ];
    }
}
