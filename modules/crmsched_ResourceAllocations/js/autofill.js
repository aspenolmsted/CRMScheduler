(function () {
    if (window.crmschedAllocationAutofill) { return; }
    window.crmschedAllocationAutofill = true;

    var module = 'crmsched_ResourceAllocations';

    function element(form, id) {
        return form.querySelector('[id="' + id + '"]');
    }

    function comboValues(form, field) {
        var date = element(form, field + '_date');
        var hours = element(form, field + '_hours');
        var minutes = element(form, field + '_minutes');
        var meridiem = element(form, field + '_meridiem');
        if (!date || !hours || !minutes) { return null; }
        return [date.value, hours.value, minutes.value, meridiem ? meridiem.value : ''];
    }

    function setCombo(form, field, value) {
        var date = element(form, field + '_date');
        var hours = element(form, field + '_hours');
        var minutes = element(form, field + '_minutes');
        var meridiem = element(form, field + '_meridiem');
        if (!date || !hours || !minutes || !value) { return; }
        date.value = value.date;
        hours.value = value.hours;
        if (!minutes.querySelector('option[value="' + value.minutes + '"]')) {
            minutes.add(new Option(value.minutes, value.minutes));
        }
        minutes.value = value.minutes;
        if (meridiem) { meridiem.value = value.meridiem; }
        var combo = window['combo_' + field];
        if (combo && combo.update) { combo.update(); }
        $(date).trigger('change');
    }

    function fillTimes(form, id, onlyEmpty) {
        var before = {
            start: comboValues(form, 'allocated_start'),
            end: comboValues(form, 'allocated_end')
        };
        $.getJSON('index.php', {
            module: module, action: 'getBlockTimes', record_id: id, to_pdf: 1
        }, function (result) {
            var block = form.elements.namedItem('schedule_block_id');
            if (!document.documentElement.contains(form) ||
                    !block || block.value !== id) { return; }
            $.each({ start: 'allocated_start', end: 'allocated_end' }, function (key, field) {
                var current = comboValues(form, field);
                if (before[key] && current &&
                        (!onlyEmpty || !before[key][0]) &&
                        current.join('|') === before[key].join('|')) {
                    setCombo(form, field, result[key]);
                }
            });
        }).fail(function (xhr, status, error) {
            console.error('Unable to load schedule block times:', error || status);
        });
    }

    function updateForm(form) {
        var fields = form.elements;
        var blockId = fields.namedItem('schedule_block_id');
        var blockName = fields.namedItem('schedule_block_name');
        var resourceId = fields.namedItem('resource_id');
        var resourceName = fields.namedItem('resource_name');
        var name = fields.namedItem('name');
        var record = fields.namedItem('record');
        var formModule = fields.namedItem('module');
        if (!formModule || formModule.value !== module ||
                !blockId || !blockName || !resourceId || !resourceName || !name || !record ||
                !comboValues(form, 'allocated_start') || !comboValues(form, 'allocated_end')) { return; }

        var state = form.crmschedAllocationState;
        if (!state) {
            state = form.crmschedAllocationState = { blockId: blockId.value, generatedName: null };
            if (!record.value && blockId.value) {
                fillTimes(form, blockId.value, true);
            }
        } else if (state.blockId !== blockId.value) {
            state.blockId = blockId.value;
            if (blockId.value) { fillTimes(form, blockId.value, false); }
        }

        if (!record.value && (!name.value || name.value === state.generatedName)) {
            var generated = blockId.value && resourceId.value && blockName.value && resourceName.value
                ? resourceName.value + ' - ' + blockName.value : '';
            if (name.value !== generated) {
                name.value = generated;
                $(name).trigger('change');
            }
            state.generatedName = generated;
        }
    }

    $(function () {
        function updateForms() {
            for (var i = 0; i < document.forms.length; i++) {
                updateForm(document.forms[i]);
            }
        }
        updateForms();
        setInterval(updateForms, 500);
    });
})();
