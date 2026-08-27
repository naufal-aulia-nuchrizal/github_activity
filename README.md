# GitHub User Activity CLI

A simple Command Line Interface (CLI) application built with native PHP to fetch and display recent public activities of any GitHub user using the GitHub REST API.

This project is part of the [roadmap.sh Backend Projects](https://roadmap.sh/projects/github-user-activity).

## Features

- **Fetch Public Events**: Retrieves recent public activities (pushes, issues, stars, repository creation, etc.) for a specified GitHub username.
- **Native PHP**: Developed purely in PHP without using any external libraries or frameworks (uses built-in `file_get_contents` and `stream_context_create`).
- **Error Handling**: Gracefully handles scenarios such as missing CLI input, non-existent GitHub users (404), or empty activity logs.

## Requirements

- **PHP**: Version 7.4 or higher installed on your system.

## Usage

1. **Clone the repository** (or copy the `github-activity.php` file):
   ```bash
   git clone [https://github.com/](https://github.com/)<your-username>/github-user-activity.git
   cd github-user-activity
