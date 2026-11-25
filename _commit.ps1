$ErrorActionPreference = "Stop"
Set-Location "C:\Users\USER\Documents\25\home-addition-contractor"

$git = "C:\Program Files\Git\mingw64\bin\git.exe"
if (-not (Test-Path $git)) {
    $git = "C:\Program Files\Git\cmd\git.exe"
}

$env:GIT_AUTHOR_NAME = "Imran Ahmed"
$env:GIT_AUTHOR_EMAIL = "me@imrandev.bd"
$env:GIT_COMMITTER_NAME = "Imran Ahmed"
$env:GIT_COMMITTER_EMAIL = "me@imrandev.bd"

& $git add -A
& $git rm -r --cached .env 2>$null

$tree = (& $git write-tree).Trim()
Write-Host "TREE=$tree"

$msgFile = Join-Path $PWD "_commitmsg.txt"
Set-Content -Path $msgFile -Value "Initial release: Timberline Roomworks home addition website, Filament ERP, and AI toolkit." -NoNewline

$commit = (& $git commit-tree $tree -F $msgFile).Trim()
Write-Host "COMMIT=$commit"

& $git update-ref refs/heads/main $commit
& $git symbolic-ref HEAD refs/heads/main

Remove-Item $msgFile -Force
Remove-Item $MyInvocation.MyCommand.Path -Force

& $git log -1 --format="Author: %an <%ae>%nCommitter: %cn <%ce>%nSubject: %s"
& $git status -sb
