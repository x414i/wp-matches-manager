document.addEventListener('DOMContentLoaded', function() {
	var modal = document.getElementById('ummm-match-modal');
	if (!modal) return;

	var contentContainer = document.getElementById('ummm-modal-content');

	// Format Scorers
	function formatScorers(scorersText) {
		if (!scorersText) return '';
		var lines = scorersText.split('\n');
		var html = '<ul class="ummm-modal-scorers-list">';
		var icon = '<svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM8 13.25A5.25 5.25 0 118 2.75a5.25 5.25 0 010 10.5z"/><path d="M5.5 8a2.5 2.5 0 115 0 2.5 2.5 0 01-5 0z"/></svg>';
		for (var i = 0; i < lines.length; i++) {
			var line = lines[i].trim();
			if (line) {
				html += '<li>' + icon + ' ' + line + '</li>';
			}
		}
		html += '</ul>';
		return html;
	}

	// Format Team Logo
	function formatLogo(url, placeholder) {
		if (url) {
			return '<img src="' + url + '" alt="' + placeholder + '">';
		}
		return '<div style="width:60px;height:60px;border-radius:50%;background:#1e1e1e;border:2px solid #333;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:24px;">⚽</div>';
	}

	// Open Modal
	document.querySelectorAll('.ummm-card').forEach(function(card) {
		card.addEventListener('click', function() {
			var matchData = this.getAttribute('data-match');
			if (!matchData) return;

			var data = JSON.parse(matchData);
			var homeName = data.home_team || 'الفريق المستضيف';
			var awayName = data.away_team || 'الفريق الضيف';
			
			var scoreFt = data.score_ft || 'VS';
			var scoreHt = data.score_ht ? 'الشوط الأول: ' + data.score_ht : '';

			var html = '';

			// Matchup
			html += '<div class="ummm-modal-matchup">';
			html += '  <div class="ummm-modal-team">';
			html += formatLogo(data.home_team_image, homeName);
			html += '    <div class="ummm-modal-team-name">' + homeName + '</div>';
			html += '  </div>';
			html += '  <div class="ummm-modal-score">';
			html += '    <h3>' + scoreFt + '</h3>';
			if (scoreHt) html += '    <p>' + scoreHt + '</p>';
			html += '  </div>';
			html += '  <div class="ummm-modal-team">';
			html += formatLogo(data.away_team_image, awayName);
			html += '    <div class="ummm-modal-team-name">' + awayName + '</div>';
			html += '  </div>';
			html += '</div>';

			// Scorers
			if (data.home_scorers || data.away_scorers) {
				html += '<div class="ummm-modal-scorers-wrap">';
				html += '  <div class="ummm-modal-scorers-col">';
				if (data.home_scorers) {
					html += '    <h4>مسجلي ' + homeName + '</h4>';
					html += formatScorers(data.home_scorers);
				}
				html += '  </div>';
				html += '  <div class="ummm-modal-scorers-col">';
				if (data.away_scorers) {
					html += '    <h4>مسجلي ' + awayName + '</h4>';
					html += formatScorers(data.away_scorers);
				}
				html += '  </div>';
				html += '</div>';
			}

			// Details List
			html += '<ul class="ummm-modal-meta-list">';
			if (data.competition) {
				html += '<li><svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM8 13.25A5.25 5.25 0 118 2.75a5.25 5.25 0 010 10.5z"/></svg> <strong>البطولة:</strong> ' + data.competition + '</li>';
			}
			if (data.match_date) {
				var datetime = data.match_date;
				if (data.match_time) datetime += ' | ' + data.match_time;
				html += '<li><svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="1" y="3" width="14" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M1 7h14" stroke="currentColor" stroke-width="1.5"/><path d="M5 1v4M11 1v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> <strong>الموعد:</strong> ' + datetime + '</li>';
			}
			if (data.stadium) {
				html += '<li><svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5z" stroke="currentColor" stroke-width="1.5"/><circle cx="8" cy="6" r="1.5" stroke="currentColor" stroke-width="1.5"/></svg> <strong>الملعب:</strong> ' + data.stadium + '</li>';
			}
			if (data.referee) {
				html += '<li><svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 8a3 3 0 100-6 3 3 0 000 6zm2-3a2 2 0 11-4 0 2 2 0 014 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg> <strong>الحكم:</strong> ' + data.referee + '</li>';
			}
			html += '</ul>';

			contentContainer.innerHTML = html;
			modal.classList.add('is-open');
		});
	});

	// Close Modal
	modal.querySelectorAll('[data-micromodal-close]').forEach(function(btn) {
		btn.addEventListener('click', function(e) {
			if (e.target === this) {
				modal.classList.remove('is-open');
			}
		});
	});

	// Escape key to close
	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape') {
			modal.classList.remove('is-open');
		}
	});
});
