# Tugboat Setup Guide for Drupal 11

This document provides step-by-step instructions for setting up Tugboat preview environments for your Drupal 11 project.

## What is Tugboat?

Tugboat is a service that automatically creates preview environments for every pull request, branch, or tag in your repository. It's perfect for:
- Reviewing code changes before merging
- QA testing
- Client previews
- Automated testing

## Prerequisites

1. A GitHub, GitLab, or Bitbucket repository
2. A Tugboat account (sign up at https://www.tugboat.qa/)
3. This repository must be accessible to Tugboat

## Step-by-Step Setup

### Step 1: Create a Tugboat Account

1. Go to https://www.tugboat.qa/
2. Click "Sign Up" or "Start Free Trial"
3. Sign up using your GitHub, GitLab, or Bitbucket account
4. Tugboat offers a free tier for open-source projects and a trial for commercial projects

### Step 2: Connect Your Repository

1. Log in to your Tugboat dashboard
2. Click "Create a New Project"
3. Select your Git provider (GitHub, GitLab, or Bitbucket)
4. Authorize Tugboat to access your repositories
5. Select this repository: `Drupal11-Site`
6. Click "Create Project"

### Step 3: Configure Your Project

1. After creating the project, Tugboat will automatically detect the `.tugboat/config.yml` file
2. The configuration is already set up in this repository
3. Review the configuration if needed:
   - PHP 8.3 with Apache
   - MySQL 8.0 database
   - Composer dependencies installation
   - Drupal site installation
   - Configuration import

### Step 4: Create Your First Preview

You can create previews in several ways:

#### Option A: From a Pull Request
1. Create a pull request in your repository
2. Tugboat will automatically build a preview environment
3. A link will appear in the PR comments

#### Option B: From a Branch
1. In Tugboat dashboard, click "Build Preview"
2. Select the branch you want to preview
3. Click "Build Preview"
4. Wait for the build to complete (usually 2-5 minutes)

#### Option C: From the Tugboat Dashboard
1. Go to your project in Tugboat
2. Click "New Preview"
3. Select a branch, tag, or commit
4. Click "Build"

### Step 5: Access Your Preview

1. Once the build is complete, click on the preview URL
2. You'll see your Drupal 11 site
3. Default login credentials:
   - **Username**: `admin`
   - **Password**: `admin`
4. A one-time login link is also generated in the build logs

### Step 6: Configure Settings (Optional)

#### Enable Auto-Refresh
1. In your Tugboat project settings, enable "Auto-refresh previews"
2. This will automatically update previews when you push new commits

#### Set Base Preview
1. Choose a base preview (usually `main` or `develop` branch)
2. New previews will clone from the base preview for faster builds
3. Recommended: Keep a base preview running for your main branch

#### Add Environment Variables
If your project needs environment variables:
1. Go to Project Settings → Environment Variables
2. Add any required variables
3. Rebuild previews to apply changes

## Configuration Files Explained

### .tugboat/config.yml
Main configuration file that defines:
- **Services**: PHP (with Apache) and MySQL
- **Init commands**: Install PHP extensions, Composer, create directories
- **Update commands**: Install dependencies, set permissions
- **Build commands**: Install Drupal, import configuration, clear caches

### .tugboat/settings.tugboat.php
Drupal settings specific to Tugboat:
- Database connection to Tugboat's MySQL service
- Trusted host patterns
- File system paths
- Debugging settings (disabled caching, verbose errors)
- Configuration sync directory

## Common Tasks

### Updating Configuration
1. Export your Drupal configuration: `drush cex -y`
2. Commit the changes to the `config/` directory
3. Push to your repository
4. Tugboat will import the configuration during the build

### Importing a Database
To import your production database:

1. Add this to `.tugboat/config.yml` under the `build` section (before site:install):
```yaml
# Download and import database backup
- curl -o /tmp/database.sql.gz https://example.com/path/to/backup.sql.gz
- gunzip /tmp/database.sql.gz
- mysql -h mysql -u tugboat -ptugboat tugboat < /tmp/database.sql
```

2. Comment out or remove the `drush site:install` line

### Adding File Syncing
To sync files from production:

Add this to `.tugboat/config.yml` under the `build` section:
```yaml
# Sync files from production
- rsync -avz user@production.example.com:/path/to/files/ "${TUGBOAT_ROOT}/web/sites/default/files/"
```

### Customizing the Build
Edit [.tugboat/config.yml](.tugboat/config.yml) to:
- Add more services (Redis, Solr, Elasticsearch, etc.)
- Install additional PHP extensions
- Run custom build scripts
- Configure different Drupal installation profiles

## Troubleshooting

### Build Failures
1. Check the build logs in Tugboat dashboard
2. Common issues:
   - Composer dependency conflicts
   - PHP memory limit
   - Database connection issues
3. Fix the issue and rebuild the preview

### Preview Not Loading
1. Check if the build completed successfully
2. Verify the `docroot` setting in config.yml
3. Check Apache/PHP error logs in Tugboat

### Configuration Import Errors
1. Make sure configuration is exported correctly
2. Check that all required modules are in composer.json
3. Configuration may need to be imported in a specific order

### Memory Issues
Add this to the `php` service in config.yml:
```yaml
commands:
  init:
    - echo "memory_limit = 512M" >> /usr/local/etc/php/conf.d/tugboat.ini
```

## Best Practices

1. **Keep Base Preview Updated**: Regularly rebuild your base preview
2. **Use Semantic Commit Messages**: Helps identify previews
3. **Clean Up Old Previews**: Delete unused previews to save resources
4. **Test Configuration**: Always test config imports in Tugboat before production
5. **Optimize Build Time**: Use base previews and cache Composer dependencies
6. **Security**: Never commit real credentials or sensitive data

## Resources

- Tugboat Documentation: https://docs.tugboatqa.com/
- Drupal on Tugboat: https://docs.tugboatqa.com/examples/drupal/
- Tugboat Support: support@tugboat.qa
- Community Slack: https://tugboatqa.slack.com/

## Getting Help

If you encounter issues:
1. Check the [Tugboat Documentation](https://docs.tugboatqa.com/)
2. Review the build logs in Tugboat dashboard
3. Contact Tugboat support
4. Ask in the Drupal Slack #tugboat channel

## Next Steps

1. ✅ Configuration files are created
2. ⏭️ Push these changes to your repository
3. ⏭️ Create a Tugboat account
4. ⏭️ Connect your repository
5. ⏭️ Build your first preview
6. ⏭️ Test and iterate

---

**Note**: Remember to commit all the `.tugboat/` directory files to your repository for Tugboat to detect and use them.
