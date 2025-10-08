<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\BluetoothPrintConnector; // Pastikan mengimpor BluetoothPrintConnector
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;  // Jika menggunakan WindowsPrintConnector
use Mike42\Escpos\PrintConnectors\USBPrintConnector;


class cPrinter extends Controller
{

/* controller printer */
    public function getPrinter(){


        return view('printer.pagePrinter');
    }

    public function print(Request $request)
    {
        $text = $request->input('text');

        $printerName = "RPP02N"; // Ganti sesuai dengan nama printer yang terdaftar di sistem kamu

        $escapedText = escapeshellarg($text);
        $command = "echo $escapedText | lp -d $printerName";

        exec($command . " 2>&1", $output, $status); // Tambahkan `2>&1` untuk ambil error output juga

        if ($status === 0) {
            return response()->json(['message' => 'Printed successfully']);
        } else {
            return response()->json([
                'error' => 'Failed to print',
                'command' => $command,
                'output' => $output,
                'status' => $status
            ], 500);
        }
    }
/* end controller printer */

}
