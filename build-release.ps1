# Builds an installable WordPress plugin ZIP with forward-slash entry paths.
# Usage: .\build-release.ps1

$ErrorActionPreference = 'Stop'

$pluginRoot = $PSScriptRoot
$pluginSlug = 'ippanel-credit-widget'
$releasesDir = Join-Path $pluginRoot 'releases'
$timestamp = Get-Date -Format 'yyyy-MM-dd-HHmmss'
$zipName = "$pluginSlug-$timestamp.zip"
$zipPath = Join-Path $releasesDir $zipName

if (-not (Test-Path $releasesDir)) {
	New-Item -ItemType Directory -Path $releasesDir | Out-Null
}

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$excludeDirs = @('.git', 'releases', '.idea', '.vscode', 'node_modules', 'vendor')
$excludeFiles = @('.gitignore', '.gitattributes', 'build-release.ps1')

if (Test-Path $zipPath) {
	Remove-Item -Force $zipPath
}

$zip = [System.IO.Compression.ZipFile]::Open($zipPath, [System.IO.Compression.ZipArchiveMode]::Create)

try {
	Get-ChildItem -Path $pluginRoot -Recurse -File | ForEach-Object {
		$full = $_.FullName
		$rel = $full.Substring($pluginRoot.Length).TrimStart('\', '/')

		$parts = $rel -split '[\\/]'
		if ($parts.Count -gt 0 -and $excludeDirs -contains $parts[0]) {
			return
		}
		if ($excludeFiles -contains $_.Name) {
			return
		}

		$entryName = ($pluginSlug + '/' + ($rel -replace '\\', '/'))
		[System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
			$zip,
			$full,
			$entryName,
			[System.IO.Compression.CompressionLevel]::Optimal
		) | Out-Null
	}
}
finally {
	$zip.Dispose()
}

Write-Host "Created: $zipPath"
