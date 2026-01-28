# Drupal Quality Checks - Setup Guide

## 🚀 Quick Start

This is a **copy-paste-ready** GitHub Actions workflow for Drupal projects. It automatically runs code quality checks on your custom code.

### Installation

1. **Copy the workflow file** to your repository:
   ```
   .github/workflows/drupal-quality-checks.yml
   ```

2. **That's it!** The workflow will automatically:
   - ✅ Detect if you use `web` or `docroot`
   - ✅ Find all custom modules and themes
   - ✅ Only run when relevant files change
   - ✅ Post results as PR comments

## 📋 What It Does

### Automatic Detection
- **Drupal Root**: Auto-detects `web` or `docroot` directory
- **Custom Code**: Scans all directories in `modules/custom` and `themes/custom`
- **File Changes**: Only runs checks when relevant files are modified

### PHP Quality Checks
Runs when PHP files change in custom code:
- **PHPCS**: Drupal coding standards validation
- **PHPStan**: Static analysis (if configured)

### Frontend Quality Checks
Runs when JS/CSS files change in custom themes:
- Automatically finds themes with `package.json`
- Runs `npm run lint` (if available)
- Runs `npm run build` (if available)

## ⚙️ Configuration

### Branch Triggers

By default, the workflow runs on PRs to these branches:
```yaml
branches:
  - main
  - master
  - dev
  - develop
```

**To customize**, edit lines 18-21 in the workflow file.

### PHP Version

Default: PHP 8.3

**To change**, edit line 100:
```yaml
php-version: '8.3'  # Change to your version
```

### Node.js Version

Default: Node.js 20

**To change**, edit line 264:
```yaml
node-version: '20'  # Change to your version
```

## 📦 Required Dependencies

### For PHP Checks

Add these to your `composer.json`:

```json
{
  "require-dev": {
    "drupal/coder": "^8.3",
    "phpstan/phpstan": "^1.10",
    "mglaman/phpstan-drupal": "^1.2",
    "phpstan/extension-installer": "^1.3"
  }
}
```

Then run:
```bash
composer require --dev drupal/coder phpstan/phpstan mglaman/phpstan-drupal
```

### For PHPStan (Optional)

Create a `phpstan.neon` file in your project root:

```neon
parameters:
  level: 1
  paths:
    - web/modules/custom
    - web/themes/custom
  excludePaths:
    - */node_modules/*
    - */vendor/*
  scanDirectories:
    - web/core
    - web/modules/contrib
```

**Note**: If no `phpstan.neon` is found, PHPStan will be skipped automatically.

## 🎯 How It Works

### Workflow Logic

```
1. Detect Changes
   ↓
2. Detect Drupal Root (web or docroot)
   ↓
3. Check File Types
   ↓
4a. PHP Files Changed?     4b. Frontend Files Changed?
    ↓ YES                       ↓ YES
    Run PHPCS + PHPStan         Run npm lint + build
    ↓ NO                        ↓ NO
    Skip                        Skip
   ↓
5. Post Summary Comment
```

### Conditional Execution

The workflow is smart about what it runs:

| Files Changed | PHP Checks | Frontend Checks |
|---------------|------------|-----------------|
| Only PHP files in custom code | ✅ Runs | ⏭️ Skips |
| Only JS/CSS files in themes | ⏭️ Skips | ✅ Runs |
| Both PHP and frontend files | ✅ Runs | ✅ Runs |
| Only config files | ⏭️ Skips | ⏭️ Skips |

## 📝 Example PR Comments

### When All Checks Pass
```
✅ PHP Quality Checks

All PHP quality checks passed!

Results:
- PHPCS (Coding Standards): ✅ Passed
- PHPStan (Static Analysis): ✅ Passed

View detailed logs
```

### When Checks Fail
```
❌ PHP Quality Checks

Some PHP quality checks failed. Please review the logs.

Results:
- PHPCS (Coding Standards): ❌ Failed
- PHPStan (Static Analysis): ✅ Passed

View detailed logs
```

## 🔧 Customization

### Skip Frontend Checks

If you don't need frontend checks, remove the `frontend_quality` job (lines 225-297).

### Add Custom Checks

Add your own steps to the `php_quality` job:

```yaml
- name: Run Custom Check
  run: |
    # Your custom command here
    vendor/bin/your-tool
```

### Change Coding Standards

Modify the PHPCS command (line 142):

```yaml
vendor/bin/phpcs \
  --standard=Drupal,DrupalPractice \  # Change standards here
  --extensions=php,module,inc \        # Change extensions here
  $paths
```

## 🐛 Troubleshooting

### "Neither 'web' nor 'docroot' directory found"

**Solution**: Your Drupal root must be named either `web` or `docroot`. If you use a different name, update line 50-57 in the workflow.

### PHPCS not found

**Solution**: Install Drupal Coder:
```bash
composer require --dev drupal/coder
```

### PHPStan errors

**Solution**: Either:
1. Fix the reported issues, OR
2. Remove `phpstan.neon` to skip PHPStan checks

### Frontend checks not running

**Solution**: Ensure your theme has:
- A `package.json` file
- Scripts defined: `"lint"` and/or `"build"`

## 🎨 Benefits

✅ **Zero Configuration** - Works out of the box  
✅ **Auto-Detection** - Finds your Drupal structure automatically  
✅ **Smart Execution** - Only runs when needed  
✅ **Clear Feedback** - Posts results as PR comments  
✅ **Flexible** - Easy to customize for your needs  
✅ **Fast** - Caches dependencies for speed  

## 📚 Additional Resources

- [Drupal Coding Standards](https://www.drupal.org/docs/develop/standards)
- [PHPCS Documentation](https://github.com/squizlabs/PHP_CodeSniffer)
- [PHPStan for Drupal](https://github.com/mglaman/phpstan-drupal)
- [GitHub Actions Documentation](https://docs.github.com/en/actions)

---

**Need help?** Check the [GitHub Actions logs](https://github.com/your-repo/actions) for detailed error messages.
