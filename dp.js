/* OGamei: copy buttons for codes, sensitivity calculator, stylish name generator. */
(function () {
  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }
  function copyText(text, btn) {
    function done() {
      var old = btn.textContent;
      btn.textContent = 'Copied';
      setTimeout(function () { btn.textContent = old; }, 1600);
    }
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
      document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); } catch (e) {}
      document.body.removeChild(ta); done();
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done, fallback);
    } else fallback();
  }
  ready(function () {
    document.querySelectorAll('table code, .copyable code').forEach(function (el) {
      var btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'copy-btn'; btn.textContent = 'Copy';
      btn.setAttribute('aria-label', 'Copy code ' + el.textContent.trim());
      btn.addEventListener('click', function () { copyText(el.textContent.trim(), btn); });
      el.parentNode.insertBefore(btn, el.nextSibling);
    });
    var calc = document.getElementById('sens-calc');
    if (calc) {
      var bases = {
        pubg: { label: 'PUBG Mobile', rows: [
          ['Camera TPP (no scope)', 120], ['Camera FPP (no scope)', 108], ['Free look', 150],
          ['Red dot / holo ADS', 52], ['2x ADS', 36], ['3x ADS', 26], ['4x ADS', 21], ['6x ADS', 14], ['8x ADS', 11],
          ['Gyro no scope', 330], ['Gyro red dot', 320], ['Gyro 3x', 220], ['Gyro 4x', 190], ['Gyro 6x', 110], ['Gyro 8x', 80]
        ]},
        freefire: { label: 'Free Fire', rows: [
          ['General', 92], ['Red dot', 88], ['2x scope', 82], ['4x scope', 76], ['Sniper scope', 62], ['Free look', 70]
        ]},
        codm: { label: 'COD Mobile', rows: [
          ['Camera (standard)', 95], ['Camera (ADS)', 82], ['Red dot / holo', 78],
          ['2x scope', 68], ['3x scope', 58], ['4x scope', 50], ['Sniper scope', 42],
          ['Gyro (standard)', 260], ['Gyro (ADS)', 210]
        ]}
      };
      var deviceFactor = { low: 1.08, mid: 1.0, flagship: 0.94, tablet: 1.14 };
      var fingerFactor = { '2': 0.94, '3': 1.0, '4': 1.05, '5': 1.08 };
      var styleFactor = { balanced: 1.0, aggressive: 1.1, precise: 0.9 };
      var out = document.getElementById('sens-output');
      function render() {
        var game = document.getElementById('sens-game').value;
        var f = deviceFactor[document.getElementById('sens-device').value] *
                fingerFactor[document.getElementById('sens-fingers').value] *
                styleFactor[document.getElementById('sens-style').value];
        var gyro = document.getElementById('sens-gyro').value === 'on';
        var rows = bases[game].rows.filter(function (r) {
          return gyro || r[0].toLowerCase().indexOf('gyro') === -1;
        });
        var html = '<h3>Your ' + bases[game].label + ' starting profile</h3><table><thead><tr><th>Setting</th><th>Value</th></tr></thead><tbody>';
        rows.forEach(function (r) {
          var v = Math.round(r[1] * f);
          if (game === 'freefire') v = Math.max(1, Math.min(100, v));
          html += '<tr><td>' + r[0] + '</td><td><strong>' + v + (game === 'freefire' ? '' : '%') + '</strong></td></tr>';
        });
        html += '</tbody></table><p>Use this as a starting point, then adjust one slider at a time in the training ground. If your aim overshoots targets, lower ADS values by 5; if it feels sluggish, raise camera values by 5.</p>';
        out.innerHTML = html;
      }
      ['sens-game', 'sens-device', 'sens-fingers', 'sens-style', 'sens-gyro'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', render);
      });
      render();
    }
    var gen = document.getElementById('name-gen');
    if (gen) {
      var maps = {
        bold: {a:'𝗮',b:'𝗯',c:'𝗰',d:'𝗱',e:'𝗲',f:'𝗳',g:'𝗴',h:'𝗵',i:'𝗶',j:'𝗷',k:'𝗸',l:'𝗹',m:'𝗺',n:'𝗻',o:'𝗼',p:'𝗽',q:'𝗾',r:'𝗿',s:'𝘀',t:'𝘁',u:'𝘂',v:'𝘃',w:'𝘄',x:'𝘅',y:'𝘆',z:'𝘇',A:'𝗔',B:'𝗕',C:'𝗖',D:'𝗗',E:'𝗘',F:'𝗙',G:'𝗚',H:'𝗛',I:'𝗜',J:'𝗝',K:'𝗞',L:'𝗟',M:'𝗠',N:'𝗡',O:'𝗢',P:'𝗣',Q:'𝗤',R:'𝗥',S:'𝗦',T:'𝗧',U:'𝗨',V:'𝗩',W:'𝗪',X:'𝗫',Y:'𝗬',Z:'𝗭'},
        script: {a:'𝒶',b:'𝒷',c:'𝒸',d:'𝒹',e:'𝑒',f:'𝒻',g:'𝑔',h:'𝒽',i:'𝒾',j:'𝒿',k:'𝓀',l:'𝓁',m:'𝓂',n:'𝓃',o:'𝑜',p:'𝓅',q:'𝓆',r:'𝓇',s:'𝓈',t:'𝓉',u:'𝓊',v:'𝓋',w:'𝓌',x:'𝓍',y:'𝓎',z:'𝓏',A:'𝒜',B:'ℬ',C:'𝒞',D:'𝒟',E:'ℰ',F:'ℱ',G:'𝒢',H:'ℋ',I:'ℐ',J:'𝒥',K:'𝒦',L:'ℒ',M:'ℳ',N:'𝒩',O:'𝒪',P:'𝒫',Q:'𝒬',R:'ℛ',S:'𝒮',T:'𝒯',U:'𝒰',V:'𝒱',W:'𝒲',X:'𝒳',Y:'𝒴',Z:'𝒵'},
        mono: {a:'𝚊',b:'𝚋',c:'𝚌',d:'𝚍',e:'𝚎',f:'𝚏',g:'𝚐',h:'𝚑',i:'𝚒',j:'𝚓',k:'𝚔',l:'𝚕',m:'𝚖',n:'𝚗',o:'𝚘',p:'𝚙',q:'𝚚',r:'𝚛',s:'𝚜',t:'𝚝',u:'𝚞',v:'𝚟',w:'𝚠',x:'𝚡',y:'𝚢',z:'𝚣',A:'𝙰',B:'𝙱',C:'𝙲',D:'𝙳',E:'𝙴',F:'𝙵',G:'𝙶',H:'𝙷',I:'𝙸',J:'𝙹',K:'𝙺',L:'𝙻',M:'𝙼',N:'𝙽',O:'𝙾',P:'𝙿',Q:'𝚀',R:'𝚁',S:'𝚂',T:'𝚃',U:'𝚄',V:'𝚅',W:'𝚆',X:'𝚇',Y:'𝚈',Z:'𝚉'}
      };
      var frames = [
        function (n) { return '꧁' + n + '꧂'; },
        function (n) { return '乂' + n + '乂'; },
        function (n) { return '『' + n + '』'; },
        function (n) { return '⚡' + n + '⚡'; },
        function (n) { return '★' + n + '★'; },
        function (n) { return '亗' + n + '亗'; },
        function (n) { return '•' + n + '•'; },
        function (n) { return '【' + n + '】'; }
      ];
      function convert(name, map) {
        return name.split('').map(function (ch) { return map[ch] || ch; }).join('');
      }
      var input = document.getElementById('name-input');
      var list = document.getElementById('name-output');
      function renderNames() {
        var base = (input.value || 'Player').trim() || 'Player';
        var variants = [];
        Object.keys(maps).forEach(function (key) {
          var styled = convert(base, maps[key]);
          variants.push(styled);
          frames.slice(0, 4).forEach(function (fr) { variants.push(fr(styled)); });
        });
        frames.forEach(function (fr) { variants.push(fr(base)); });
        list.innerHTML = '';
        variants.forEach(function (v) {
          var li = document.createElement('li');
          var span = document.createElement('span'); span.textContent = v;
          var btn = document.createElement('button');
          btn.type = 'button'; btn.className = 'copy-btn'; btn.textContent = 'Copy';
          btn.addEventListener('click', function () { copyText(v, btn); });
          li.appendChild(span); li.appendChild(btn); list.appendChild(li);
        });
      }
      input.addEventListener('input', renderNames);
      renderNames();
    }
  });
})();
