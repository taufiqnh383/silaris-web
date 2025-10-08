<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Si Laris - Print</title>
  <x-linkAbove />
</head>
<body>
  <x-sidebar/>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Kelola Peralatan</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Persediaan</li>
          <li class="breadcrumb-item active">Peralatan</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    @include('inc.messages')

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">
                <h2>Scan & Connect to Bluetooth Printer</h2>
                <button id="scanBtn" class="btn btn-primary">Scan Bluetooth Printer</button>
                <button id="printBtn" class="btn btn-success" disabled>Test Print</button>
                <br><br><br>
                <p id="status">Status: Not connected</p>
                <p id="deviceName">Device: -</p>
              </h5>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Form untuk mencetak via backend -->
    <section>
      <h3>Send Print via Backend</h3>
      <form id="printForm" action="{{ route('print') }}" method="POST">
        @csrf
        <textarea name="text" rows="4" class="form-control" placeholder="Masukkan teks untuk dicetak"></textarea><br>
        <button type="submit" class="btn btn-primary">Print via Backend</button>
      </form>
    </section>
  </main><!-- End #main -->

  <x-footerAdmin />
  <x-jsBottom />

  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script>
    const scanBtn = document.getElementById("scanBtn");
    const printBtn = document.getElementById("printBtn");
    const statusEl = document.getElementById("status");
    const deviceNameEl = document.getElementById("deviceName");

    let printerDevice;

    scanBtn.addEventListener("click", async () => {
      try {
        statusEl.textContent = "Status: Scanning...";
        printerDevice = await navigator.bluetooth.requestDevice({
          acceptAllDevices: true,
          optionalServices: ['0000ffe0-0000-1000-8000-00805f9b34fb']
        });

        deviceNameEl.textContent = "Device: " + (printerDevice.name || "Unknown");

        const server = await printerDevice.gatt.connect();
        statusEl.textContent = "Status: Connected";

        printerDevice.addEventListener('gattserverdisconnected', () => {
          statusEl.textContent = "Status: Disconnected.";
          printBtn.disabled = true;
        });

        printBtn.disabled = false;
      } catch (error) {
        console.error("Bluetooth error:", error);
        statusEl.textContent = "Status: Error - " + error.message;
      }
    });

    printBtn.addEventListener("click", async () => {
      if (!printerDevice || !printerDevice.gatt.connected) {
        try {
          await printerDevice.gatt.connect();
          statusEl.textContent = "Status: Reconnected.";
        } catch (err) {
          statusEl.textContent = "Status: Failed to reconnect - " + err.message;
          return;
        }
      }

      const text = "Test Print via Web Bluetooth\n\n";

      $.ajax({
        url: "/print",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          text: text
        },
        success: function(response) {
          statusEl.textContent = "Status: Printed!";
        },
        error: function(error) {
          statusEl.textContent = "Status: Print error.";
        }
      });
    });
  </script>
</body>
</html>
