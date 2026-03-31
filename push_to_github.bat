@echo off
REM Script pour pousser vers GitHub

cd "c:\Users\LINTON\Downloads\iran-war (1)\iran-war"

REM Si .git n'existe pas, cloner le dépôt
if not exist .git (
    echo Clonage du dépôt...
    git clone https://github.com/tanjona2711/IRAN-GUERRE-EXAM.git .
)

REM Ajouter tous les fichiers
echo Ajout des fichiers...
git add -A

REM Créer un commit
echo Commit...
git commit -m "Correction: Problème de publication d'articles - Changement d'ENUM et encodage UTF-8"

REM Pousser vers main
echo Envoi vers GitHub...
git push origin main

pause
