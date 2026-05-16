#!/usr/bin/env pwsh

# Change to the script directory
$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $scriptDir

Write-Host "Starting CodeIgniter 4 Development Server..." -ForegroundColor Green
Write-Host "Opening Google Chrome..." -ForegroundColor Cyan

# Common Chrome installation paths
$chromePaths = @(
    "C:\Program Files\Google\Chrome\Application\chrome.exe",
    "C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
    "$env:LOCALAPPDATA\Google\Chrome\Application\chrome.exe"
)

$chromeFound = $false
foreach ($path in $chromePaths) {
    if (Test-Path $path) {
        Start-Process -FilePath $path -ArgumentList "http://localhost:8080"
        $chromeFound = $true
        Write-Host "Chrome opened at http://localhost:8080" -ForegroundColor Green
        break
    }
}

if (-not $chromeFound) {
    Write-Host "Chrome not found. Please open http://localhost:8080 manually in your browser." -ForegroundColor Yellow
}

Write-Host "Starting dev server..." -ForegroundColor Green
& php spark serve
