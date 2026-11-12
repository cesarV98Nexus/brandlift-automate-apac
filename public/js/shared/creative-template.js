    function formatCreativeGroupLabel(groupName, tagType) {
        const cleanGroup = String(groupName || '').trim();
        const cleanTag = String(tagType || '').trim();
        if (cleanGroup && cleanTag) {
            const lowerGroup = cleanGroup.toLowerCase();
            const lowerTag = cleanTag.toLowerCase();
            if (lowerGroup === lowerTag || lowerGroup.endsWith('_' + lowerTag)) {
                return cleanGroup;
            }
            return `${cleanGroup}_${cleanTag}`;
        }
        return cleanGroup || cleanTag || '';
    }

    function generateCreativeHTML(questionsData, w, h, sheetId, campaign, market, groupName, tagType, clickUrl, theme = 'dark') {
        const isDark = theme === 'dark';
        const resolvedGroupLabel = formatCreativeGroupLabel(groupName, tagType);
        const resolvedWebhookUrl = sheetId
            ? `${window.BRANDLIFT_SUBMIT_URL}?sheetId=${sheetId}`
            : '';

        const bgStyle = isDark
            ? 'background:linear-gradient(160deg,#0a1628 0%,#0d2b5e 35%,#1a4a8a 50%,#0d2b5e 65%,#0a1628 100%);'
            : 'background:linear-gradient(160deg,#f8fafc 0%,#e2e8f0 35%,#cbd5e1 50%,#e2e8f0 65%,#f8fafc 100%);';

        const textStyle = isDark ? 'color:#ffffff;' : 'color:#000050;';
        const btnBg = isDark ? '#ffffff' : '#000050';
        const btnText = isDark ? '#000050' : '#ffffff';
        const glow = isDark ? 'rgba(30,100,200,0.25)' : 'rgba(255,255,255,0.6)';
        const footerColor = isDark ? 'rgba(255,255,255,0.6)' : 'rgba(0,0,80,0.6)';

        let html = `<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Brandlift Survey</title>
<style>
 .screen { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 16px 14px 34px 14px; box-sizing: border-box; z-index: 1; transition: opacity 0.4s ease, transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
 .screen.slow-transition { transition: opacity 1.4s ease, transform 1.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
 .screen.hidden { opacity: 0; transform: scale(0.85); pointer-events: none; }
 .screen.active { opacity: 1; transform: scale(1); pointer-events: auto; }
 .question-box { width: 100%; max-width: 264px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px; box-sizing: border-box; padding: 0 4px; overflow: hidden; flex-shrink: 0; text-align: center; }
 .question-text { font-weight: 800; text-align: center; width: 100%; word-break: break-word; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }
 .answers-box { display: flex; flex-direction: column; align-items: center; width: 100%; flex-shrink: 0; }
 .btn-anim { transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275), background-color 0.2s ease; }
 .btn-anim:hover { transform: scale(1.04); opacity: 0.92 !important; }
 .btn-anim:active { transform: scale(0.96); }
</style>
<script>
 ${clickUrl ? `var clickTag = "${clickUrl}";` : ''}
 var webhookUrl = "${resolvedWebhookUrl}";
 var surveyData = {};
 var sessionUserId = Date.now().toString() + Math.floor(Math.random() * 1000).toString();
 var answeredQuestions = {};
 var answersSubmitted = false;

 function fitQuestionTexts() {
   var qTexts = document.querySelectorAll('.question-text');
   for (var i = 0; i < qTexts.length; i++) {
     var el = qTexts[i];
     var box = el.parentElement;
     if (!box) continue;
     var maxH = box.clientHeight || 64;
     var maxW = box.clientWidth || 264;
     var size = parseFloat(window.getComputedStyle(el).fontSize) || 16;
     while ((el.scrollHeight > maxH || el.scrollWidth > maxW) && size > 8.5) {
       size -= 0.5;
       el.style.fontSize = size + 'px';
       el.style.lineHeight = Math.max(11, Math.round(size * 1.22)) + 'px';
     }
   }
 }

 window.onload = function() {
   fitQuestionTexts();
   var q1 = document.getElementById('screen-q1');
   if (q1) q1.classList.add('slow-transition');
   setTimeout(function() { showScreen('screen-q1'); fitQuestionTexts(); }, 150);
 };

 function showScreen(id) {
   var screens = document.getElementsByClassName('screen');
   for (var i = 0; i < screens.length; i++) {
     screens[i].classList.remove('slow-transition');
     screens[i].classList.remove('active');
     screens[i].classList.add('hidden');
   }
   if (document.getElementById(id)) {
     document.getElementById(id).classList.remove('hidden');
     document.getElementById(id).classList.add('active');
     fitQuestionTexts();
     if (id === 'screen-thanks' && window.parent) {
         window.parent.postMessage('brandlift_finished', '*');
     }
   }
 }

 function storeAnswer(qNum, qText, aText) {
   surveyData['q' + qNum] = qText;
   surveyData['a' + qNum] = aText;
   surveyData['campaign'] = "${campaign}";
   surveyData['market'] = "${market}";
   surveyData['group'] = "${resolvedGroupLabel}";
   surveyData['tagType'] = "${tagType}";
   surveyData['userId'] = sessionUserId;
 }

 function selectAnswer(el, qNum, qText, aText, nextScreen, isLast) {
   if (answeredQuestions[qNum] || answersSubmitted) return;
   answeredQuestions[qNum] = true;
   if (el && el.parentElement) {
     el.parentElement.style.pointerEvents = 'none';
   }
   storeAnswer(qNum, qText, aText);
   if (isLast) {
     submitAnswers();
   }
   setTimeout(function() {
     showScreen(nextScreen);
   }, 300);
 }

 function submitAnswers() {
   if (answersSubmitted) return;
   answersSubmitted = true;
   if (webhookUrl && webhookUrl.trim() !== "") {
     fetch(webhookUrl, {
       method: 'POST',
       keepalive: true,
       headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
       body: new URLSearchParams(surveyData).toString()
     }).catch(function(e) { console.error(e); });
   }
 }
<\/script>
<\/head>
<body style="margin:0;padding:0;overflow:hidden;">
<div style="width:${w}px;height:${h}px;${bgStyle}position:relative;overflow:hidden;font-family:Arial,Helvetica,sans-serif;box-sizing:border-box;">
 <div style="position:absolute;width:200%;height:200%;top:-80%;left:-50%;background:radial-gradient(ellipse at center,${glow} 0%,transparent 60%);pointer-events:none;"></div>`;

        questionsData.forEach((q, idx) => {
            const qNum = idx + 1;
            const nextScreen = qNum < questionsData.length ? `screen-q${qNum+1}` : `screen-thanks`;
            const display = qNum === 1 ? 'active' : 'hidden';

            // Dynamic scaling based on answer count and question text length
            const ansCount = q.answers.length;
            const qLen = (q.question || '').length;
            let qFontSize, btnFontSize, btnPadding, btnGap, btnMaxWidth, qBoxHeight, screenPaddingTop;

            if (ansCount <= 2) {
                qBoxHeight = 68;
                screenPaddingTop = 18;
                btnFontSize = 14;
                btnPadding = '10px 24px';
                btnGap = 8;
                btnMaxWidth = 250;
                if (qLen <= 30) qFontSize = 18;
                else if (qLen <= 60) qFontSize = 15;
                else if (qLen <= 100) qFontSize = 13;
                else if (qLen <= 150) qFontSize = 11;
                else qFontSize = 9.5;
            } else if (ansCount === 3) {
                qBoxHeight = 62;
                screenPaddingTop = 14;
                btnFontSize = 13;
                btnPadding = '8px 22px';
                btnGap = 6;
                btnMaxWidth = 250;
                if (qLen <= 30) qFontSize = 16;
                else if (qLen <= 60) qFontSize = 14;
                else if (qLen <= 100) qFontSize = 12;
                else if (qLen <= 150) qFontSize = 10.5;
                else qFontSize = 9;
            } else if (ansCount === 4) {
                qBoxHeight = 56;
                screenPaddingTop = 12;
                btnFontSize = 12;
                btnPadding = '6px 18px';
                btnGap = 5;
                btnMaxWidth = 240;
                if (qLen <= 30) qFontSize = 15;
                else if (qLen <= 60) qFontSize = 13;
                else if (qLen <= 100) qFontSize = 11.5;
                else if (qLen <= 150) qFontSize = 10;
                else qFontSize = 8.5;
            } else if (ansCount === 5) {
                qBoxHeight = 48;
                screenPaddingTop = 10;
                btnFontSize = 11;
                btnPadding = '5px 16px';
                btnGap = 4;
                btnMaxWidth = 230;
                if (qLen <= 30) qFontSize = 13.5;
                else if (qLen <= 60) qFontSize = 12;
                else if (qLen <= 100) qFontSize = 10.5;
                else qFontSize = 8.5;
            } else {
                qBoxHeight = 44;
                screenPaddingTop = 8;
                btnFontSize = 10.5;
                btnPadding = '4px 14px';
                btnGap = 3;
                btnMaxWidth = 230;
                if (qLen <= 30) qFontSize = 12.5;
                else if (qLen <= 60) qFontSize = 11;
                else qFontSize = 8.5;
            }

            html += `
 <div id="screen-q${qNum}" class="screen ${display}" style="padding-top:${screenPaddingTop}px;">
  <div class="question-box" style="height:${qBoxHeight}px;max-height:${qBoxHeight}px;">
   <div class="question-text" style="${textStyle}font-size:${qFontSize}px;line-height:${Math.round(qFontSize*1.22)}px;">${q.question}</div>
  </div>
  <div class="answers-box" style="gap:${btnGap}px;">`;

            q.answers.forEach(a => {
                html += `
   <div onclick="selectAnswer(this, '${qNum}', '${(q.question || '').replace(/'/g,"\\'").replace(/"/g,"&quot;")}', '${(a || '').replace(/'/g,"\\'").replace(/"/g,"&quot;")}', '${nextScreen}', ${qNum === questionsData.length});" class="btn-anim" style="background:${btnBg};border-radius:100px;padding:${btnPadding};text-align:center;cursor:pointer;font-family:Arial,Helvetica,sans-serif;font-size:${btnFontSize}px;font-weight:700;color:${btnText};letter-spacing:0.3px;width:80%;max-width:${btnMaxWidth}px;box-sizing:border-box;box-shadow:0 4px 10px rgba(0,0,0,0.15);">${a}</div>`;
            });

            html += `
  </div>
 </div>`;
        });

        html += `
 <div id="screen-thanks" class="screen hidden" style="justify-content:center;padding-top:20px;">
  <div style="${textStyle}font-size:22px;font-weight:800;text-align:center;line-height:1.4;margin-bottom:15px;text-shadow:0 2px 4px rgba(0,0,0,0.3);">¡Muchas gracias<br>por su opinión!</div>
 </div>
 <div style="position:absolute;bottom:10px;right:14px;font-family:Arial,Helvetica,sans-serif;font-size:11px;color:${footerColor};letter-spacing:0.5px;z-index:2;"><span style="font-weight:800;">WPP</span><span style="font-weight:400;"> Media</span></div>
</div>
<\/body>
</html>`;
        return html;
    }
