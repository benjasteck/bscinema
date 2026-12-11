document.addEventListener('DOMContentLoaded', function () {

        function initBlogObserver() {
            const allBlogContents = document.querySelectorAll('.blogContent');
            const blogTexts = document.querySelectorAll('.blogText');
            let activePost = null;

            // Check viewport width
            if (window.innerWidth <= 1024) {
                // Mobile/tablet: show all texts, no sticky behavior
                blogTexts.forEach(text => {
                    text.classList.remove('hide-text', 'show-text');
                });
                return;
            }

            const hideAllText = () => {
                blogTexts.forEach(text => {
                    text.classList.remove('show-text');
                    text.classList.add('hide-text');
                });
            };

            const observerOptions = {
                root: null,
                rootMargin: '-20px 0px -70% 0px',
                threshold: 0
            };

            const postObserver = new IntersectionObserver((entries) => {

                let newActivePost = null;

                const sortedEntries = entries.sort(
                    (a, b) => a.boundingClientRect.top - b.boundingClientRect.top
                );

                for (let entry of sortedEntries) {

                    const currentPost = entry.target;

                    if (entry.isIntersecting && entry.boundingClientRect.top > 0) {

                        newActivePost = currentPost;

                    } else if (entry.boundingClientRect.top < 0) {

                        const currentPostId = parseInt(currentPost.id.replace('post', ''));
                        const previousPostId = currentPostId - 1;

                        if (previousPostId >= 1) {
                            newActivePost = document.getElementById(`post${previousPostId}`);
                        }

                    }

                }

                // 🔧 FIX: if nothing found, use DOM order relative to activePost
                if (!newActivePost && activePost) {

                    const postsArray = Array.from(allBlogContents);
                    const currentIndex = postsArray.indexOf(activePost);

                    if (currentIndex > 0) {
                        newActivePost = postsArray[currentIndex - 1];
                    }

                }

                if (newActivePost && newActivePost !== activePost) {

                    console.log("Previous active:", activePost ? activePost.id : "none");
                    console.log("New active:", newActivePost.id);

                    hideAllText();

                    const newActiveText = newActivePost.querySelector('.blogText');

                    if (newActiveText) {
                        newActiveText.classList.remove('hide-text');
                        newActiveText.classList.add('show-text');
                    }

                    activePost = newActivePost;

                }

            }, observerOptions);

            allBlogContents.forEach(content => postObserver.observe(content));

            // Initial load state
            if (allBlogContents.length > 0) {

                hideAllText();

                const firstPostText = allBlogContents[0].querySelector('.blogText');

                if (firstPostText) {
                    firstPostText.classList.remove('hide-text');
                    firstPostText.classList.add('show-text');
                    activePost = allBlogContents[0];
                }

            }

        }

        // Initialize on page load
        initBlogObserver();

        // Re-init on resize
        window.addEventListener('resize', () => {
            initBlogObserver();
        });

    });