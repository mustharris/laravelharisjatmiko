<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 0 20px;">
    @include('layouts.header')

    <div class="container mt-5" style="max-width: 960px; margin: 0 auto; padding: 20px;">
        <h1 class="mb-4" style="font-size: 36px; font-weight: bold; color: #333; text-align: center;">MY KONTAK</h1>

        <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
            <p style="font-size: 18px; line-height: 1.6; margin-bottom: 15px;">
                <strong>HP:</strong> <a href="https://wa.me/6282226000034" style="color: #192395; text-decoration: none; font-weight: bold;" target="_blank">https://wa.me/6282226000034?text=hallo</a>
            </p>
            <p style="font-size: 18px; line-height: 1.6; margin-bottom: 15px;">
                <strong>Email:</strong> <a href="harrisjatmiko@gmail.com" style="color: #192395; text-decoration: none; font-weight: bold;">harrisjatmiko@gmail.com</a>
            </p>
        </div>

        <!-- Form Pesan ke WhatsApp -->
        <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); margin-top: 30px;">
            <h2 style="font-size: 24px; font-weight: bold; color: #333; margin-bottom: 20px;">Hibungi Saya</h2>
            <form id="waForm" onsubmit="return sendToWhatsApp();">
                <div style="margin-bottom: 15px;">
                    <label>Nama:</label>
                    <input type="text" id="nama" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Nomor HP:</label>
                    <input type="text" id="hp" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Email:</label>
                    <input type="email" id="email" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Pesan:</label>
                    <textarea id="pesan" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;" rows="4"></textarea>
                </div>
                <button type="submit" style="background-color: #192395; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                    Kirim
                </button>
            </form>
        </div>
    </div>

    <script>
        function sendToWhatsApp() {
            var nama = document.getElementById('nama').value;
            var hp = document.getElementById('hp').value;
            var email = document.getElementById('email').value;
            var pesan = document.getElementById('pesan').value;
            var nomorTujuan = '6282226000034';
            var text = `Nama: ${nama}%0ANomor HP: ${hp}%0AEmail: ${email}%0APesan: ${pesan}`;
            var url = `https://wa.me/${nomorTujuan}?text=${text}`;
            window.open(url, '_blank');
            return false;
        }
    </script>

    @include('layouts.footer')
</body>
