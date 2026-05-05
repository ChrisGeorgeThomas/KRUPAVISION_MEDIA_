<footer class="bg-black border-t border-white/10 mt-12 py-12">
    <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 text-center">
        <div class="text-accent font-bold text-xl mb-6 uppercase tracking-widest">
            <?php bloginfo( 'name' ); ?>
        </div>
        <div class="flex justify-center space-x-6 mb-8 text-sm text-white/60">
            <a href="#" class="hover:text-white">Privacy Policy</a>
            <a href="#" class="hover:text-white">Terms of Use</a>
            <a href="#" class="hover:text-white">Help Center</a>
            <a href="#" class="hover:text-white">Contact Us</a>
        </div>
        
        <div class="flex justify-center mb-8">
            <a href="https://www.youtube.com/@FRDOMINICVALANMANALOFFICIAL" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 text-white/60 hover:text-[#FF0000] transition-colors">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.5 12 3.5 12 3.5s-7.505 0-9.377.55a3.016 3.016 0 0 0-2.122 2.136C0 8.084 0 12 0 12s0 3.916.501 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.55 9.377.55 9.377.55s7.505 0 9.377-.55a3.016 3.016 0 0 0 2.122-2.136C24 15.916 24 12 24 12s0-3.916-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
                <span class="font-bold tracking-wider text-sm uppercase">Watch on YouTube</span>
            </a>
        </div>

        <p class="text-xs text-white/30 uppercase tracking-widest">
            &copy; <?php echo date( 'Y' ); ?> CAZE LABS. All rights reserved.
        </p>
    </div>
</footer>

<script>
const ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
document.addEventListener('DOMContentLoaded', () => {
    
    // --- Watch Later Mechanics ---
    function getCookie(name) {
        var value = "; " + document.cookie;
        var parts = value.split("; " + name + "=");
        if (parts.length === 2) return parts.pop().split(";").shift();
        return null;
    }

    function getCookieObj(name) {
        let val = getCookie(name);
        if (val) {
            try { return JSON.parse(decodeURIComponent(val)); } catch(e) {}
        }
        return null;
    }
    
    function setCookieObj(name, obj) {
        var exdate = new Date();
        exdate.setDate(exdate.getDate() + 30);
        document.cookie = name + "=" + encodeURIComponent(JSON.stringify(obj)) + "; path=/; expires=" + exdate.toUTCString();
    }

    // Helper to get language-specific cookie name
    function getWatchLaterCookieName() {
        const lang = getCookie('user_lang') || 'en';
        return 'cl_watch_later_' + lang;
    }

    const wlCookieName = getWatchLaterCookieName();
    let savedVideos = getCookieObj(wlCookieName) || [];

    let likedVideos = getCookieObj('cl_liked_videos') || [];

    function updateButtons() {
        // Refresh savedVideos from cookie in case it changed (or just use local var)
        const currentSaved = getCookieObj(getWatchLaterCookieName()) || [];
        
        document.querySelectorAll('.cl-watch-later-btn').forEach(btn => {
            const vidId = btn.getAttribute('data-video-id');
            const iconAdd = btn.querySelector('.icon-add');
            const iconCheck = btn.querySelector('.icon-check');
            const btnText = btn.querySelector('.btn-text');
            
            if (currentSaved.includes(vidId)) {
                iconAdd.classList.add('hidden');
                iconCheck.classList.remove('hidden');
                if(btnText) btnText.textContent = "Saved to Watch Later";
                btn.classList.add('text-accent');
            } else {
                iconAdd.classList.remove('hidden');
                iconCheck.classList.add('hidden');
                if(btnText) btnText.textContent = "Watch Later";
                btn.classList.remove('text-accent');
            }
        });

        document.querySelectorAll('.cl-like-btn').forEach(btn => {
            const vidId = btn.getAttribute('data-video-id');
            if (likedVideos.includes(vidId)) {
                btn.classList.add('text-accent');
            } else {
                btn.classList.remove('text-accent');
            }
        });
    }

    document.body.addEventListener('click', (e) => {
        const btn = e.target.closest('.cl-watch-later-btn');
        if (btn) {
            e.preventDefault();
            const vidId = btn.getAttribute('data-video-id');
            const currentWlName = getWatchLaterCookieName();
            let currentSaved = getCookieObj(currentWlName) || [];

            if (currentSaved.includes(vidId)) {
                currentSaved = currentSaved.filter(id => id !== vidId);
            } else {
                currentSaved.push(vidId);
            }
            setCookieObj(currentWlName, currentSaved);
            updateButtons();
            
            if(!document.getElementById('content-watch-later')?.classList.contains('hidden')) {
                loadWatchLaterVideos();
            }
        }
        
        const likeBtn = e.target.closest('.cl-like-btn');
        if (likeBtn) {
            e.preventDefault();
            const vidId = likeBtn.getAttribute('data-video-id');
            const countSpan = likeBtn.querySelector('.cl-like-count');
            
            let actionType = '';
            if (likedVideos.includes(vidId)) {
                likedVideos = likedVideos.filter(id => id !== vidId);
                likeBtn.classList.remove('text-accent');
                actionType = 'unlike';
                if(countSpan) countSpan.textContent = Math.max(0, parseInt(countSpan.textContent) - 1);
            } else {
                likedVideos.push(vidId);
                likeBtn.classList.add('text-accent');
                actionType = 'like';
                if(countSpan) countSpan.textContent = parseInt(countSpan.textContent) + 1;
            }
            setCookieObj('cl_liked_videos', likedVideos);

            const params = new URLSearchParams();
            params.append('action', 'cl_toggle_like');
            params.append('video_id', vidId);
            params.append('type', actionType);
            fetch(ajaxurl, { method: 'POST', body: params });
        }
    });

    updateButtons();

    // --- Load Watch Later Grid via AJAX ---
    window.loadWatchLaterVideos = function() {
        const grid = document.getElementById('watch-later-grid');
        const empty = document.getElementById('watch-later-empty');
        if(!grid) return;
        
        const currentSaved = getCookieObj(getWatchLaterCookieName()) || [];
        
        if (currentSaved.length === 0) {
            grid.innerHTML = '';
            empty.classList.remove('hidden');
            return;
        }

        empty.classList.add('hidden');
        grid.innerHTML = '<div class="col-span-full py-12 text-center text-white/50"><svg class="animate-spin h-8 w-8 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg></div>';
        
        const params = new URLSearchParams();
        params.append('action', 'get_watch_later_videos');
        currentSaved.forEach(id => params.append('video_ids[]', id));
        
        fetch(ajaxurl, {
            method: 'POST',
            body: params
        })
        .then(res => res.text())
        .then(html => {
            grid.innerHTML = html;
            updateButtons(); 
        });
    };

    // Auto-load if url has #watch-later hash
    if(window.location.hash === '#watch-later' && typeof switchTab !== 'undefined') {
        switchTab('watch-later');
    }
});

// Override inline switchTab to trigger ajax
if (typeof switchTab !== 'undefined') {
    const originalSwitchTab = switchTab;
    window.switchTab = function(tab) {
        originalSwitchTab(tab);
        if(tab === 'watch-later') {
            loadWatchLaterVideos();
        }
    };
}
</script>

<?php wp_footer(); ?>
</body>
</html>
