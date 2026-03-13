$xampp = "C:\xampp"
$control = Join-Path $xampp "xampp-control.exe"

if (Test-Path $control) {
    Start-Process $control
    Write-Host "XAMPP Control Panel opened. Start Apache and MySQL from there."
} else {
    Write-Error "xampp-control.exe not found at C:\xampp. Install XAMPP first or update this script path."
}
