# Tugboat Label-Based Builds Setup Guide

This repository uses a GitHub Action to control when Tugboat preview environments are built. Instead of building automatically for every PR, you can now choose which PRs get Tugboat previews by adding a label.

## 🏷️ How to Use

1. **Open a Pull Request** - Create your PR as normal
2. **Add the Label** - Add the `Run Tugboat` label to trigger a preview build
3. **Wait for Build** - The GitHub Action will trigger Tugboat and post a comment with the preview URL
4. **Access Preview** - Click the URL in the PR comment to view your preview environment

## ⚙️ Setup Instructions

### Step 1: Get Your Tugboat API Token

1. Log in to [Tugboat Dashboard](https://dashboard.tugboatqa.com)
2. Navigate to **Settings** → **API Tokens**
3. Click **Generate New Token**
4. Copy the token value (you won't be able to see it again!)

### Step 2: Get Your Tugboat Repository ID

1. In Tugboat Dashboard, navigate to your repository
2. Look at the URL: `https://dashboard.tugboatqa.com/[org]/[repo-id]`
3. Copy the `repo-id` portion (it's a long alphanumeric string)

### Step 3: Add GitHub Secrets and Variables

#### Add the API Token (Secret)
1. Go to your GitHub repository
2. Navigate to **Settings** → **Secrets and variables** → **Actions**
3. Click **New repository secret**
4. Name: `TUGBOAT_API_TOKEN`
5. Value: Paste your Tugboat API token
6. Click **Add secret**

#### Add the Repository ID (Variable)
1. In the same **Secrets and variables** → **Actions** page
2. Click the **Variables** tab
3. Click **New repository variable**
4. Name: `TUGBOAT_REPO_ID`
5. Value: Paste your Tugboat repository ID
6. Click **Add variable**

### Step 4: Create the GitHub Label

You can create the label in several ways:

**Option A: GitHub UI**
1. Go to **Issues** → **Labels**
2. Click **New label**
3. Name: `Run Tugboat`
4. Color: `#0052CC` (or your preference)
5. Description: `Trigger Tugboat preview build for this PR`
6. Click **Create label**

**Option B: GitHub CLI**
```bash
gh label create "Run Tugboat" --color 0052CC --description "Trigger Tugboat preview build for this PR"
```

**Option C: Automatically**
The label will be created automatically when you first try to use it.

### Step 5: Configure Tugboat (Optional)

If you want to prevent Tugboat from building automatically (recommended):

1. Go to Tugboat Dashboard → Your Repository → **Settings**
2. Under **Build Settings**, disable automatic builds for pull requests
3. The GitHub Action will now be the only way to trigger builds

## 🎯 Benefits

- ✅ **Cost Control** - Only build previews when needed
- ✅ **Flexibility** - Add/remove label anytime during PR lifecycle
- ✅ **Visibility** - Clear indication which PRs have previews
- ✅ **Team Control** - Anyone can trigger builds by adding the label

## 🔧 Troubleshooting

### Action fails with "Failed to create preview"
- Check that `TUGBOAT_API_TOKEN` secret is set correctly
- Verify `TUGBOAT_REPO_ID` variable matches your repository
- Ensure your Tugboat account has available resources

### No preview URL in comment
- The preview might still be building
- Check the [Tugboat Dashboard](https://dashboard.tugboatqa.com) for build status
- The URL will be available once the build completes

### Label doesn't trigger the action
- Ensure the label name is exactly `Run Tugboat` (case-sensitive)
- Check the **Actions** tab for workflow runs
- Verify the workflow file is in `.github/workflows/`

## 📝 Notes

- The workflow triggers on: label added, label removed, and new commits (if label is present)
- Existing previews remain available even if you remove the label
- You can rebuild by removing and re-adding the label
- Multiple PRs can have independent Tugboat previews
