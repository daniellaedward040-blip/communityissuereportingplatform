<?php
// issue-details.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Details - CommunityCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Add your styles here */
        .issue-details {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .issue-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .comment {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .comment-meta {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }
        
        .status-history {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <header>
        <!-- Same header as index.php -->
    </header>

    <div class="container">
        <div id="issueDetails" class="issue-details">
            <!-- Issue details will be loaded here -->
        </div>
        
        <div class="issue-details" style="margin-top: 1rem;">
            <h3>Comments</h3>
            <div id="comments"></div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
            <form id="commentForm" style="margin-top: 2rem;">
                <div class="form-group">
                    <label for="comment">Add a Comment</label>
                    <textarea id="comment" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const issueId = urlParams.get('id');

        async function loadIssueDetails() {
            try {
                const response = await fetch(`api/issues.php?action=single&id=${issueId}`);
                const data = await response.json();
                
                if (data.success) {
                    displayIssue(data.issue);
                }
            } catch (error) {
                console.error('Failed to load issue:', error);
            }
        }

        async function addComment(comment) {
            try {
                const response = await fetch(`api/issues.php?action=comment&id=${issueId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ comment })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Comment added successfully');
                    document.getElementById('comment').value = '';
                    loadIssueDetails();
                }
            } catch (error) {
                console.error('Failed to add comment:', error);
            }
        }

        function displayIssue(issue) {
            const container = document.getElementById('issueDetails');
            
            let statusHistory = '';
            if (issue.status_history) {
                statusHistory = '<div class="status-history"><h4>Status History</h4>';
                issue.status_history.forEach(history => {
                    statusHistory += `
                        <p>
                            <strong>${history.new_status}</strong> - 
                            ${new Date(history.changed_at).toLocaleString()} 
                            by ${history.changed_by_name}
                        </p>
                    `;
                });
                statusHistory += '</div>';
            }

            container.innerHTML = `
                ${issue.image_path ? `<img src="${issue.image_path}" alt="Issue" class="issue-image">` : ''}
                <h2>${issue.title}</h2>
                <p><strong>Category:</strong> ${issue.category}</p>
                <p><strong>Location:</strong> ${issue.location}</p>
                <p><strong>Reported by:</strong> ${issue.reporter_name}</p>
                <p><strong>Date:</strong> ${new Date(issue.created_at).toLocaleString()}</p>
                <p><strong>Status:</strong> 
                    <span class="issue-status status-${issue.status}">${issue.status}</span>
                </p>
                <p><strong>Description:</strong></p>
                <p>${issue.description}</p>
                ${statusHistory}
            `;

            // Display comments
            const commentsContainer = document.getElementById('comments');
            if (issue.comments && issue.comments.length > 0) {
                let commentsHtml = '';
                issue.comments.forEach(comment => {
                    commentsHtml += `
                        <div class="comment">
                            <div class="comment-meta">
                                <strong>${comment.user_name}</strong> - 
                                ${new Date(comment.created_at).toLocaleString()}
                            </div>
                            <p>${comment.comment}</p>
                        </div>
                    `;
                });
                commentsContainer.innerHTML = commentsHtml;
            } else {
                commentsContainer.innerHTML = '<p>No comments yet.</p>';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadIssueDetails();

            const commentForm = document.getElementById('commentForm');
            if (commentForm) {
                commentForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const comment = document.getElementById('comment').value;
                    addComment(comment);
                });
            }
        });
    </script>
</body>
</html>