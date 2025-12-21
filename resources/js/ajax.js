document.addEventListener('DOMContentLoaded', function () {

    // Helper to handle fetch responses and errors

    async function handleFetchResponse(response) {
        if (response.status === 401 || response.status === 419) {
            window.location.href = '/login';
            return null;
        }

        // Handle authorization errors (403)
        if (response.status === 403) {
            try {
                const data = await response.json();
                if (data.error) {
                    showToast(data.error, 'error');
                } else if (data.message) {
                    showToast(data.message, 'error');
                } else {
                    showToast('You are not authorized to perform this action.', 'error');
                }
            } catch (e) {
                showToast('You are not authorized to perform this action.', 'error');
            }
            return null;
        }

        return response.json();
    }

    // Helper to update answer count on the page
    function updateAnswerCount(delta) {
        const countEl = document.getElementById('answers-count');
        const labelEl = document.getElementById('answers-label');
        if (countEl) {
            const newCount = parseInt(countEl.textContent.trim(), 10) + delta;
            countEl.textContent = newCount;
            if (labelEl) {
                labelEl.textContent = newCount === 1 ? 'Answer' : 'Answers';
            }
        }
    }

    // Handle Question Follow
    document.querySelectorAll('.ajax-follow-question').forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const button = form.querySelector('button');
            const originalContent = button.innerHTML;
            button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                });

                const data = await handleFetchResponse(response);
                if (!data) return;

                if (data.success) {
                    showToast(data.message);
                    // Update button state
                    if (data.following) {
                        button.className = "px-3 py-1.5 text-sm font-medium text-text-secondary bg-surface-highlight rounded hover:bg-surface-highlight/80 hover:text-text-primary transition-colors flex items-center gap-1.5";
                        button.innerHTML = `
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                            </svg>
                            Following
                        `;
                        button.title = "Unfollow question";
                    } else {
                        button.className = "px-3 py-1.5 text-sm font-medium text-white bg-accent rounded hover:bg-accent-hover transition-colors flex items-center gap-1.5";
                        button.innerHTML = `
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Follow
                        `;
                        button.title = "Follow question";
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('An error occurred', 'error');
            } finally {
                button.disabled = false;
            }
        });
    });

    // Handle Tag Follow
    document.querySelectorAll('.ajax-follow-tag').forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const button = form.querySelector('button');
            button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                });

                const data = await handleFetchResponse(response);
                if (!data) return;

                if (data.success) {
                    showToast(data.message);
                    // Update button state
                    if (data.following) {
                        button.className = "px-3 py-1.5 text-sm font-medium text-text-secondary bg-surface-highlight rounded hover:bg-surface-highlight/80 hover:text-text-primary transition-colors";
                        button.textContent = "Following";
                    } else {
                        button.className = "px-3 py-1.5 text-sm font-medium text-white bg-accent rounded hover:bg-accent-hover transition-colors";
                        button.textContent = "Follow";
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('An error occurred', 'error');
            } finally {
                button.disabled = false;
            }
        });
    });

    // Handle Question Delete
    document.querySelectorAll('.ajax-delete-question').forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete this question?')) return;

            try {
                const response = await fetch(form.action, {
                    method: 'POST', // Method spoofing handled by _method field usually, but fetch needs POST
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        _method: 'DELETE'
                    })
                });

                const data = await handleFetchResponse(response);
                if (!data) return;

                if (data.success) {
                    showToast(data.message); // Show the success message
                    setTimeout(() => {
                        window.location.href = data.redirect; // Then redirect after a short delay
                    }, 500); // Adjust delay as needed
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('An error occurred', 'error');
            }
        });
    });

    // Handle Post Answer
    const postAnswerForm = document.querySelector('.ajax-post-answer');
    if (postAnswerForm) {
        postAnswerForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const button = postAnswerForm.querySelector('button[type="submit"]');
            const textarea = postAnswerForm.querySelector('textarea');
            button.disabled = true;

            try {
                const response = await fetch(postAnswerForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        body: textarea.value
                    })
                });

                const data = await handleFetchResponse(response);
                if (!data) return;

                if (data.success) {
                    showToast(data.message);
                    textarea.value = '';
                    // Append new answer
                    const answersList = document.getElementById('answers-list');
                    // Create a temp container to parse HTML
                    const temp = document.createElement('div');
                    temp.innerHTML = data.html;
                    answersList.prepend(temp.firstElementChild);

                    // Update answer count
                    updateAnswerCount(1);

                    // Re-attach listeners to new elements (edit/delete buttons)
                    attachAnswerListeners(answersList.firstElementChild);
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('An error occurred', 'error');
            } finally {
                button.disabled = false;
            }
        });
    }

    // Function to attach listeners to answer elements (update/delete)
    function attachAnswerListeners(container) {
        // Update Answer
        container.querySelectorAll('.ajax-update-answer').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const button = form.querySelector('button[type="submit"]');
                const textarea = form.querySelector('textarea');
                const answerId = form.dataset.answerId;
                button.disabled = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            _method: 'PUT',
                            body: textarea.value
                        })
                    });

                    const data = await handleFetchResponse(response);
                    if (!data) return;

                    if (data.success) {
                        showToast(data.message);
                        // Update the display div
                        const displayDiv = document.getElementById('answer-display' + answerId);
                        const proseDiv = displayDiv.querySelector('.prose');

                        proseDiv.innerHTML = data.body.replace(/\n/g, '<br>');

                        // Update edited timestamp - find timestamp container in header
                        const container = document.getElementById('answer-container' + answerId);
                        const timestampContainer = container.querySelector('.text-xs.text-text-tertiary');
                        if (timestampContainer) {
                            // Find or create edited indicator
                            let editedIndicator = timestampContainer.querySelector('.italic');
                            if (!editedIndicator) {
                                const separator = document.createElement('span');
                                separator.className = 'text-zinc-600';
                                separator.textContent = ' • ';
                                editedIndicator = document.createElement('span');
                                editedIndicator.className = 'italic';
                                editedIndicator.textContent = 'edited';
                                timestampContainer.appendChild(separator);
                                timestampContainer.appendChild(editedIndicator);
                            }
                        }

                        // Toggle back to view mode
                        window.toggleAnswerEdit(answerId);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('An error occurred', 'error');
                } finally {
                    button.disabled = false;
                }
            });
        });

        // Delete Answer
        container.querySelectorAll('.ajax-delete-answer').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (!confirm('Delete this answer permanently?')) return;

                const answerId = form.dataset.answerId;
                const container = document.getElementById('answer-container' + answerId);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            _method: 'DELETE'
                        })
                    });

                    const data = await handleFetchResponse(response);
                    if (!data) return;

                    if (data.success) {
                        showToast(data.message);
                        container.remove();
                        // Update answer count
                        updateAnswerCount(-1);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('An error occurred', 'error');
                }
            });
        });
    }

    // Handle Post Comment
    document.querySelectorAll('.ajax-post-comment').forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const textarea = form.querySelector('textarea');
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ body: textarea.value })
                });

                const data = await handleFetchResponse(response);
                if (data && data.success) {
                    showToast(data.message);
                    textarea.value = '';

                    const containerDiv = form.closest('.mt-6');
                    const list = containerDiv.querySelector('ul');

                    if (list) {
                        // Append new comment HTML
                        const temp = document.createElement('div');
                        temp.innerHTML = data.html;
                        const newComment = temp.firstElementChild;
                        list.prepend(newComment);

                        // Attach listeners to the new comment
                        attachCommentListeners(newComment);
                    } else {

                        window.location.reload(); //No comments exist
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Error posting comment', 'error');
            } finally {
                button.disabled = false;
            }
        });
    });

    //  Function to attach listeners to comment elements (update/delete)
    function attachCommentListeners(container = document) {
        //Update Comment
        container.querySelectorAll('.ajax-update-comment').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const button = form.querySelector('button[type="submit"]');
                const textarea = form.querySelector('textarea');
                const commentId = form.dataset.commentId;
                button.disabled = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            _method: 'PUT',
                            body: textarea.value
                        })
                    });

                    const data = await handleFetchResponse(response);
                    if (data && data.success) {
                        showToast(data.message);
                        // Update the display div
                        const textContainer = document.querySelector(`#comment-display-${commentId} .comment-content`);
                        if (textContainer) textContainer.innerHTML = data.body;

                        const timeSpan = document.querySelector(`#comment-display-${commentId} .comment-timestamp`);

                        if (timeSpan && data.edited_at_html) {
                            // Update the text to show the new time and "Edited" status
                            timeSpan.innerHTML = data.edited_at_html;
                        }
                        window.toggleCommentEdit(commentId);

                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('Error updating comment', 'error');
                } finally {
                    button.disabled = false;
                }
            });
        });

        // Delete Comment
        container.querySelectorAll('.ajax-delete-comment').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (!confirm('Delete this comment?')) return;

                const commentId = form.dataset.commentId;
                const listItem = document.getElementById('comment-' + commentId);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ _method: 'DELETE' })
                    });

                    const data = await handleFetchResponse(response);
                    if (data && data.success) {
                        showToast(data.message);
                        if (listItem) listItem.remove();
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('Error deleting comment', 'error');
                }
            });
        });
    }

    // Initial attachment
    attachCommentListeners();

    // Initial attachment for existing answers
    const answersList = document.getElementById('answers-list');
    if (answersList) {
        attachAnswerListeners(answersList);
    }

    // Handle Voting
    document.querySelectorAll('[data-vote-type]').forEach(voteContainer => {
        const voteType = voteContainer.dataset.voteType;
        const voteId = voteContainer.dataset.voteId;
        const voteButtons = voteContainer.querySelectorAll('.vote-btn');
        const voteScoreElement = voteContainer.querySelector('.vote-score');

        voteButtons.forEach(button => {
            button.addEventListener('click', async function (e) {
                e.preventDefault();

                // Add click animation
                button.style.transform = 'scale(0.85)';
                setTimeout(() => {
                    button.style.transform = 'scale(1)';
                }, 150);

                // Check if user is logged in
                if (!document.querySelector('meta[name="csrf-token"]')) {
                    window.location.href = '/login';
                    return;
                }

                const isPositive = button.dataset.votePositive === 'true';
                const url = `/${voteType}s/${voteId}/vote`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ is_positive: isPositive })
                    });

                    const data = await handleFetchResponse(response);
                    if (!data) return;

                    if (data.error) {
                        showToast(data.error, 'error');
                        return;
                    }

                    if (data.success) {
                        // Update vote score
                        voteScoreElement.textContent = data.vote_score;
                        // Update total votes
                        const voteTotalElement = voteContainer.querySelector('.vote-total');
                        if (voteTotalElement) {
                            voteTotalElement.textContent = `${data.total_votes} votes`;
                        }

                        // Update button states
                        const upvoteBtn = voteContainer.querySelector('.upvote');
                        const downvoteBtn = voteContainer.querySelector('.downvote');

                        // Add no-hover to prevent blue color while still hovering
                        button.classList.add('no-hover');

                        // Set up one-time mouseleave event to remove no-hover
                        const handleMouseLeave = () => {
                            const handleMouseEnter = () => {
                                button.classList.remove('no-hover');
                                button.removeEventListener('mouseenter', handleMouseEnter);
                            };
                            button.addEventListener('mouseenter', handleMouseEnter, { once: true });
                            button.removeEventListener('mouseleave', handleMouseLeave);
                        };
                        button.addEventListener('mouseleave', handleMouseLeave, { once: true });

                        if (data.user_vote) {
                            if (data.user_vote.is_positive) {
                                upvoteBtn.classList.remove('text-text-secondary', 'text-red-500', 'text-blue-500');
                                upvoteBtn.classList.add('text-green-500');
                                downvoteBtn.classList.remove('text-red-500', 'text-green-500', 'text-blue-500');
                                downvoteBtn.classList.add('text-text-secondary');
                            } else {
                                downvoteBtn.classList.remove('text-text-secondary', 'text-green-500', 'text-blue-500');
                                downvoteBtn.classList.add('text-red-500');
                                upvoteBtn.classList.remove('text-green-500', 'text-red-500', 'text-blue-500');
                                upvoteBtn.classList.add('text-text-secondary');
                            }
                        } else {
                            // No vote - reset both
                            upvoteBtn.classList.remove('text-green-500', 'text-red-500', 'text-blue-500');
                            upvoteBtn.classList.add('text-text-secondary');
                            downvoteBtn.classList.remove('text-green-500', 'text-red-500', 'text-blue-500');
                            downvoteBtn.classList.add('text-text-secondary');
                        }

                        // --- Move answer in DOM if needed (vote sorting) ---
                        if (voteType === 'answer') {
                            const answerContainer = voteContainer.closest('[id^="answer-container"]');
                            const answersList = document.getElementById('answers-list');
                            if (answerContainer && answersList && answerContainer.parentElement === answersList) {
                                // If this is the accepted answer, do nothing (should always be first)
                                if (!answerContainer.querySelector('.accept-answer-btn[data-accepted="true"]')) {
                                    // Get all answer containers except the accepted one
                                    const answerDivs = Array.from(answersList.children).filter(div => div !== answerContainer && !div.querySelector('.accept-answer-btn[data-accepted="true"]'));
                                    // Get this answer's vote score
                                    const score = parseInt(answerContainer.querySelector('.vote-score')?.textContent || '0', 10);
                                    // Find the correct position (descending)
                                    let inserted = false;
                                    for (let i = 0; i < answerDivs.length; ++i) {
                                        const otherScore = parseInt(answerDivs[i].querySelector('.vote-score')?.textContent || '0', 10);
                                        if (score >= otherScore) {
                                            answersList.insertBefore(answerContainer, answerDivs[i]);
                                            inserted = true;
                                            break;
                                        }
                                    }
                                    if (!inserted) {
                                        answersList.appendChild(answerContainer);
                                    }
                                }
                            }
                        }
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('An error occurred', 'error');
                }
            });
        });
    });

    // Handle Accept Answer
    document.addEventListener('click', async function (e) {
        const acceptBtn = e.target.closest('.accept-answer-btn');
        if (!acceptBtn) return;

        e.preventDefault();
        const answerId = acceptBtn.dataset.answerId;
        const isAccepted = acceptBtn.dataset.accepted === 'true';

        try {
            const response = await fetch(`/answers/${answerId}/accept`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            const data = await handleFetchResponse(response);
            if (!data) return;

            if (data.success) {
                showToast(data.message);

                // Remove accepted state from all answers
                document.querySelectorAll('.accept-answer-btn').forEach(btn => {
                    btn.dataset.accepted = 'false';
                    btn.classList.remove('bg-green-900/30', 'text-green-400', 'border-green-500/50', 'hover:bg-green-900/50');
                    btn.classList.add('bg-surface-highlight', 'text-text-secondary', 'border-surface-highlight', 'hover:bg-accent/10', 'hover:text-accent', 'hover:border-accent/50');
                    btn.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l5 5L20 6" />
                        </svg>
                        Accept
                    `;
                    // Remove accepted badge from all answers
                    const answerContainer = btn.closest('[id^="answer-container"]');
                    if (answerContainer) {
                        answerContainer.classList.remove('border-2', 'border-green-500/50', 'bg-green-900/5');
                    }
                });

                if (data.is_accepted) {
                    // Set this answer as accepted
                    acceptBtn.dataset.accepted = 'true';
                    acceptBtn.classList.remove('bg-surface-highlight', 'text-text-secondary', 'border-surface-highlight', 'hover:bg-accent/10', 'hover:text-accent', 'hover:border-accent/50');
                    acceptBtn.classList.add('bg-green-900/30', 'text-green-400', 'border-green-500/50', 'hover:bg-green-900/50');
                    acceptBtn.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l5 5L20 6" />
                        </svg>
                        Accepted
                    `;

                    // Add border and background to answer card
                    const answerContainer = acceptBtn.closest('[id^="answer-container"]');
                    if (answerContainer) {
                        answerContainer.classList.add('border-2', 'border-green-500/50', 'bg-green-900/5');
                        // Move accepted answer to top
                        const answersList = document.getElementById('answers-list');
                        if (answersList && answerContainer.parentElement === answersList) {
                            answersList.insertBefore(answerContainer, answersList.firstElementChild);
                        }
                    }

                    // Add solved badge next to question title if not present
                    const questionTitleContainer = document.querySelector('h1.text-2xl')?.parentElement;
                    if (questionTitleContainer && !document.getElementById('solved-badge')) {
                        const solvedBadge = document.createElement('span');
                        solvedBadge.id = 'solved-badge';
                        solvedBadge.className = 'bg-green-900/30 text-green-400 text-sm font-bold px-2.5 py-1 rounded border border-green-500/50 inline-flex items-center gap-1.5 shrink-0';
                        solvedBadge.innerHTML = `
                            Solved
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l5 5L20 6" />
                            </svg>
                        `;
                        questionTitleContainer.appendChild(solvedBadge);
                    }
                } else {
                    // Remove solved badge from question title
                    const solvedBadge = document.getElementById('solved-badge');
                    if (solvedBadge) {
                        solvedBadge.remove();
                    }
                    // Move unaccepted answer to its correct position by vote score
                    const answerContainer = acceptBtn.closest('[id^="answer-container"]');
                    const answersList = document.getElementById('answers-list');
                    if (answerContainer && answersList && answerContainer.parentElement === answersList) {
                        // Get all answer containers except the accepted one
                        const answerDivs = Array.from(answersList.children).filter(div => div !== answerContainer);
                        // Get this answer's vote score
                        const score = parseInt(answerContainer.querySelector('.vote-score')?.textContent || '0', 10);
                        // Find the correct position (descending)
                        let inserted = false;
                        for (let i = 0; i < answerDivs.length; ++i) {
                            const otherScore = parseInt(answerDivs[i].querySelector('.vote-score')?.textContent || '0', 10);
                            if (score >= otherScore) {
                                answersList.insertBefore(answerContainer, answerDivs[i]);
                                inserted = true;
                                break;
                            }
                        }
                        if (!inserted) {
                            answersList.appendChild(answerContainer);
                        }
                    }
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    if (!location.hash) return;

    const el = document.querySelector(location.hash);
    if (!el) return;

    el.focus({ preventScroll: true });

    el.classList.add(
        'ring-2',
        'ring-accent',
        'ring-offset-2',
        'animate-pulse'
    );

    setTimeout(() => {
        el.classList.remove(
            'ring-2',
            'ring-accent',
            'ring-offset-2',
            'animate-pulse'
        );
    }, 3000);
});