# sync-to-xampp.ps1
# Synchronise le projet Magic Brush vers XAMPP htdocs
# Usage : Faites un clic droit → Exécuter avec PowerShell

$source = "C:\Users\ACHIDI FRANCK\Desktop\Magic brush"
$destination = "C:\xampp\htdocs\magic-brush"

Write-Host "🔄 Synchronisation Magic Brush → XAMPP..." -ForegroundColor Cyan

# Exclure les fichiers git et cache
$exclude = @('.git', 'node_modules', '.DS_Store', 'Thumbs.db', '*.md', 'sync-to-xampp.ps1')

robocopy $source $destination /MIR /XD ".git" "node_modules" /XF ".DS_Store" "Thumbs.db" "*.md" "sync-to-xampp.ps1" /NFL /NDL /NJH /NJS

if ($LASTEXITCODE -le 3) {
    Write-Host "✅ Synchronisation terminée avec succès !" -ForegroundColor Green
    Write-Host "🌐 Site accessible sur : http://localhost/magic-brush/" -ForegroundColor Yellow
} else {
    Write-Host "❌ Erreur lors de la synchronisation (code: $LASTEXITCODE)" -ForegroundColor Red
}

Start-Sleep -Seconds 2
