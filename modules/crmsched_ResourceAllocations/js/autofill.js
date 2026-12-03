(function () {
    var CFG = { module: 'crmsched_ResourceAllocations', action: 'getBlockTimes', idField: 'schedule_block_id', start: 'allocated_start', end: 'allocated_end' };

    function setCombo(field, v) {
        var d = document.getElementById(field + '_date');
        var h = document.getElementById(field + '_hours');
        var m = document.getElementById(field + '_minutes');
        var mer = document.getElementById(field + '_meridiem');
        if (!d || !h || !m || !v) { return; }
        d.value = v.date;
        h.value = v.hours;
        if (!m.querySelector('option[value="' + v.minutes + '"]')) {
            m.add(new Option(v.minutes, v.minutes));
        }
        m.value = v.minutes;
        if (mer) { mer.value = v.meridiem; }
        var combo = window['combo_' + field];
        if (combo && combo.update) { combo.update(); }
        $(d).trigger('change');
    }

    function fill(id) {
        if (!id) { return; }
        $.getJSON('index.php', {
            module: CFG.module, action: CFG.action, record_id: id, to_pdf: 1
        }, function (r) {
            setCombo(CFG.start, r.start);
            setCombo(CFG.end, r.end);
        });
    }

    $(function () {
        var last = $('#' + CFG.idField).val();
        setInterval(function () {
            var cur = $('#' + CFG.idField).val();
            if (cur !== last) {
                last = cur;
                fill(cur);
            }
        }, 500);
    });
})();
