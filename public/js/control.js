let modalIndex = 1;
let callbackFunctions = {};

function modalClose(modalId, isClosing) {
	let modal = $('#' + modalId);
	if(!isClosing) modal.modal('dispose');
	modal.remove();
}

function modalCallback(modalId, data) {
	let callback = callbackFunctions[modalId];
	if(callback) {
		if(typeof(callback) == 'object' || typeof(callback) == 'string') {
			formSubmit(callback);
		} else {
			callback(data);
		}
		callbackFunctions[modalId] = null;
	}
}

function newModal(cloneFrom, callback) {
	const modalId = 'm-' + modalIndex++;
	const modal = $(cloneFrom).clone(true).attr('id', modalId);
	$("body").append(modal);
	if(callback) callbackFunctions[modalId] = callback;
	modal[0].addEventListener('hidden.bs.modal', event => {
		modalClose(modalId, true);
	})
	modal.modal('show');
	return modal;
}

function getForm(form) {
	if(!form) {
		form = document.mainform;
	} else if(typeof(form) == 'string') {
		form = $('#' + form).find('form')[0];
	}
	return form;
}

function formSubmit(form, action) {
	form = getForm(form);
	if(action) form.action = action;
	if(form._modal && form._modal.value) {
		modalSubmit(form);
	} else {
		form.submit();
	}
}

function setValue(form, name, value, submits = true) {
	form = getForm(form);
	let target = $(form).find('[name="' + name + '"]');
	target.val(value);
	let type = target.attr('type');
	if(type == 'checkbox' || type == 'radio') target.props('checked', true);
	if(submits) formSubmit(form);
}

function showConfirm(message, callback, cloneFrom='#modal-confirm') {
	let modal = newModal(cloneFrom, callback);
	
	modal.find('[name="message"]').html(message);
	if(callback) {
		modal.find('[name="cancel"]').show();
		modal.find('[name="ok"]').on('click', callback);
	} else {
		modal.find('[name="cancel"]').hide();
	}
}

function showSuccess(message) {
	newModal('#modal-success').find('[name="message"]').html(message);
}

function showAlert(message, callback) {
	showConfirm(message, callback, '#modal-danger');
}

function modalOpen(url, callback, options) {
	const modal = newModal('#modal-load', callback);
	const modalId = modal.attr('id');
	const objUrl = new URL(url);
	options = options || {};
	objUrl.searchParams.set('_modal', modalId);
	if(options.select) objUrl.searchParams.set('_select', options.select);
	modal.find('.modal-dialog').loadReplace(objUrl.href);
}
$.fn.extend({
	loadReplace: function(url, data) {
		const tmp = $("<div/>");
		const target = this;
		target.html($('#modal-load .modal-dialog').html());
		tmp.load(url, data, function(){
			target.empty().html(tmp.html());
			target.find('form').on('submit', function(event){
				if(!$(this).attr('prevent-submit')) modalSubmit(this);
				event.preventDefault();
			});
		});
		return this;
	}
});

function modalSubmit(form) {
	const modalId = form._modal.value;
	const modal = $('#' + modalId);
	let url = form.action;
	let data = getFormData(form);
	modal.find('.modal-dialog').loadReplace(url, data);
}

function getFormData(form) {
	let data = {};
	$(form).find(':input').each(function(){
		if($(this).is(':disabled')) return;
		var type = $(this).attr('type');
		var name = $(this).attr('name');
		var value = $(this).val();
		if(name == '' || value == '') return;
		if(type == 'submit' || type == 'button') return;
		if(type == 'radio' || type == "checkbox") {
			if(!$(this).is(':checked')) return;
		}
		data[name] = value;
	});
	return data;
}

function openSelect(url, form, targetName, selectMode = '1') {
	modalOpen(url, function(data){
		setValue(form, targetName, data.id);
	}, { select: selectMode });
}
function openSelectMulti(url, form, targetName) {
	openSelect(url, form, targetName, '2');
}

function modalSelect(modalId, selectId) {
	modalCallback(modalId, {id: selectId});
	modalClose(modalId);
}

function modalSelectMulti(modalId, notSelectedMessage) {
	var selectIds = getCheckedValues('#' + modalId + ' [name="_select_rows"]');
	if(!selectIds) {
		showConfirm(notSelectedMessage);
		return false;
	}
	modalSelect(modalId, selectIds);
}

function getCheckedValues(target, defaultAll) {
	var arr = new Array();
	var isAll = true;
	$(target).each(function(){
		if(this.checked) {
			arr.push(this.value);
		} else {
			isAll = false;
		}
	});
	if(defaultAll && isAll) return '';
	return arr.join(",");
}

function checkAll(target, check) {
	$(target).each(function(){
		this.checked = check;
	});
}
