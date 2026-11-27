<#
.SYNOPSIS
    Deploys Apex Sports Club Management System to XAMPP localhost and imports sports_club_db.
#>

$ErrorActionPreference = 'Stop'

$sourceDir = $PSScriptRoot
$xamppDir  = 'C:\xampp'
$htdocsDir = Join-Path $xamppDir 'htdocs\sports-club-management'
$mysqlExe  = Join-Path $xamppDir 'mysql\bin\mysql.exe'
$sqlFile   = Join-Path $sourceDir 'database\sports_club_db.sql'

if (-not (Test-Path $xamppDir)) {
    Write-Host "XAMPP was not found at C:\xampp." -ForegroundColor Red
    Write-Host "Install XAMPP first via winget: winget install --id ApacheFriends.Xampp.8.2 -e" -ForegroundColor Yellow
    exit 1
}

Write-Host "Copying project files to $htdocsDir ..." -ForegroundColor Cyan
if (Test-Path $htdocsDir) {
    Remove-Item -Path $htdocsDir -Recurse -Force
}
New-Item -ItemType Directory -Path $htdocsDir -Force | Out-Null

Get-ChildItem -Path $sourceDir -Force | Where-Object {
    $_.Name -notin @('.git', '.env')
} | Copy-Item -Destination $htdocsDir -Recurse -Force

if (-not (Test-Path $mysqlExe)) {
    Write-Host "mysql.exe not found at $mysqlExe. Please import database\sports_club_db.sql via phpMyAdmin." -ForegroundColor Yellow
} else {
    Write-Host "Importing database/sports_club_db.sql into MySQL..." -ForegroundColor Cyan
    try {
        Get-Content -Path $sqlFile -Raw | & $mysqlExe -u root
        Write-Host "Database 'sports_club_db' imported successfully!" -ForegroundColor Green
    } catch {
        Write-Host "Could not connect to MySQL automatically. Ensure MySQL is started in XAMPP Control Panel, then import database\sports_club_db.sql in phpMyAdmin." -ForegroundColor Yellow
    }
}

Write-Host ""
Write-Host "=== Localhost URLs ===" -ForegroundColor Green
Write-Host "Home Page:        http://localhost/sports-club-management/"
Write-Host "Login Page:       http://localhost/sports-club-management/login.php"
Write-Host "Admin Dashboard:  http://localhost/sports-club-management/admin/index.php"
Write-Host ""
Write-Host "Demo Accounts (password: password):"
Write-Host "  Admin:  admin@apexsportsclub.com"
Write-Host "  Member: aarav@example.com"
