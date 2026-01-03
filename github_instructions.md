# How to Push Your Code to GitHub

Since **Git** is not installed or configured in your system's PATH, I cannot push the code for you automatically. 
Please follow these steps to manually upload your application to your GitHub account (`sandeepgera6`).

### Step 1: Install Git
1. Download Git from [git-scm.com/download/win](https://git-scm.com/download/win).
2. Install it (keep all default settings).
3. **Important**: Restart your computer or your terminal/VS Code ensures the `git` command is recognized.

### Step 2: Create a Repository on GitHub
1. Go to [https://github.com/new](https://github.com/new).
2. Repository name: `coaching-center` (or any name you prefer).
3. Visibility: **Public** or **Private** (your choice).
4. Do **not** check "Initialize this repository with a README" (since we already have local files).
5. Click **Create repository**.

### Step 3: Upload the Code
Open your specific folder `c:\xampp\htdocs\CoachingCenter` in a terminal (Command Prompt or PowerShell) and run these commands one by one:

```powershell
# Initialize git in the folder
git init

# Add all files to staging
git add .

# Commit the files
git commit -m "Initial release of Coaching Center App"

# Rename the main branch to 'main'
git branch -M main

# Link to your new repository
# Replace the URL below if you chose a different name
git remote add origin https://github.com/sandeepgera6/coaching-center.git

# Push the code
git push -u origin main
```

If it asks for a username/password:
- **Username**: `sandeepgera6`
- **Password**: Your GitHub **Personal Access Token** (Passwords are no longer supported for CLI). 
  - *If you don't have a token, go to Settings -> Developer Settings -> Personal access tokens -> Tokens (classic) -> Generate new token.*

### All Done!
Refresh your GitHub page, and you should see all your files.
