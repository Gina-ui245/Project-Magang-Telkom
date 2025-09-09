<!DOCTYPE html>
<html>
<head><title>OTP</title></head>
<body>
    <form method="POST" action="/otp">
        @csrf
        <label>Kode OTP (6 digit)</label>
        <input type="text" name="otp" required maxlength="6">
        <br>
        <button type="submit">Verifikasi OTP</button>
    </form>
    @error('otp') <p>{{ $message }}</p> @enderror
</body>
</html>
