$(function ($) {
  "use strict";

  function formatMoney(amount) {
    const numericAmount = Number(amount || 0);
    const formatted = new Intl.NumberFormat('id-ID', {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2
    }).format(numericAmount);

    return currSymbolPosition === 'right' ? formatted + currSymbol : currSymbol + formatted;
  }

  function syncChoiceState(target, value) {
    $("[data-choice-target='" + target + "']").removeClass('active');
    $("[data-choice-target='" + target + "'][data-choice-value='" + value + "']").addClass('active');
  }

  function setSectionOpen($card, open) {
    $card.toggleClass('open', open);
  }

  function isCashPaymentMethod() {
    const paymentText = ($("select[name='payment_method'] option:selected").text() || '').toLowerCase();
    return paymentText.indexOf('cash') > -1 || paymentText.indexOf('tunai') > -1;
  }

  function focusSearchInput() {
    const searchInput = document.getElementById('posSearchInput');
    if (!searchInput) {
      return;
    }

    searchInput.focus();
    searchInput.select();
  }

  function focusCashInput() {
    const cashInput = document.getElementById('cashReceivedInput');
    if (!cashInput || !$('#cashPaymentPanel').hasClass('active')) {
      return;
    }

    cashInput.focus();
    cashInput.select();
  }

  function formatShortcutAmount(amount) {
    const numericAmount = Number(amount || 0);

    if (numericAmount >= 1000000) {
      return (numericAmount / 1000000).toLocaleString('id-ID') + ' jt';
    }

    if (numericAmount >= 1000) {
      return (numericAmount / 1000).toLocaleString('id-ID') + ' rb';
    }

    return numericAmount.toLocaleString('id-ID');
  }

  function getRoundedCashTargets(total) {
    const numericTotal = Math.max(Math.ceil(Number(total || 0)), 0);
    const increments = [1000, 2000, 5000, 10000, 20000, 50000, 100000];
    const targets = [];

    increments.forEach(function (increment) {
      const rounded = Math.ceil(numericTotal / increment) * increment;
      if (rounded >= numericTotal && targets.indexOf(rounded) === -1) {
        targets.push(rounded);
      }
    });

    if (targets.length === 0) {
      targets.push(numericTotal);
    }

    return targets.sort(function (left, right) {
      return left - right;
    }).slice(0, 4);
  }

  function renderCashQuickButtons() {
    const total = parseFloat($('#cashTotalLabel').data('total') || $('.grandTotal').text() || 0) || 0;
    const targets = getRoundedCashTargets(total);

    targets.forEach(function (target, index) {
      const $button = $(".pos-cash-quick-btn[data-cash-shortcut='next-" + (index + 1) + "']");
      if ($button.length < 1) {
        return;
      }

      $button.attr('data-cash-amount', target);
      $button.text(formatShortcutAmount(target));
    });
  }

  function ensureFastCashMethod() {
    const $paymentMethod = $("select[name='payment_method']");
    if ($paymentMethod.val()) {
      return;
    }

    const $cashOption = $paymentMethod.find('option').filter(function () {
      const text = ($(this).text() || '').toLowerCase();
      return text.indexOf('cash') > -1 || text.indexOf('tunai') > -1;
    }).first();

    if ($cashOption.length > 0) {
      $paymentMethod.val($cashOption.val()).trigger('change');
    }
  }

  function getManualTax() {
    return parseFloat($("input[name='tax_amount']").val() || 0) || 0;
  }

  function getConfiguredTaxAmount() {
    const subtotal = parseFloat($('#subtotal').text() || 0) || 0;

    if (defaultPosTaxType === 'percentage') {
      return (subtotal * (parseFloat(defaultPosTaxValue || 0) || 0)) / 100;
    }

    return parseFloat(defaultPosTaxValue || 0) || 0;
  }

  function refreshAutoTax() {
    const $taxInput = $("input[name='tax_amount']");
    if (($taxInput.data('tax-auto') + '') !== '1') {
      return;
    }

    const configuredTax = getConfiguredTaxAmount();
    $taxInput.val(configuredTax.toFixed(2).replace(/\.00$/, ''));
  }

  function getManualDiscount() {
    return parseFloat($("input[name='discount_amount']").val() || 0) || 0;
  }

  function updateOrderSummary() {
    refreshAutoTax();
    const subtotal = parseFloat($('#subtotal').text() || 0) || 0;
    const shipping = parseFloat($('#shipping').text() || 0) || 0;
    const tax = getManualTax();
    const discount = getManualDiscount();
    const grandTotal = Math.max((subtotal + tax + shipping) - discount, 0);

    $('#tax').text(tax.toFixed(2).replace(/\.00$/, ''));
    $('#discount').text(discount.toFixed(2).replace(/\.00$/, ''));
    $('.grandTotal').text(grandTotal.toFixed(2).replace(/\.00$/, ''));
    $('#posRunningTotal').text(formatMoney(grandTotal));
    $('#cashTotalLabel').data('total', grandTotal);
    renderCashQuickButtons();
  }

  function updateCashSummary() {
    const total = parseFloat($('#cashTotalLabel').data('total') || $('.grandTotal').text() || 0) || 0;
    const received = parseFloat($("input[name='cash_received']").val() || 0) || 0;
    const change = received > total ? received - total : 0;

    $("input[name='cash_change']").val(change.toFixed(2));
    $('#cashTotalLabel').text(formatMoney(total));
    $('#cashChangeLabel').text(formatMoney(change));
  }

  function toggleCashPanel() {
    const paymentStatus = $("select[name='payment_status']").val() || $("input[name='payment_status']").val() || 'Pending';
    const shouldShow = isCashPaymentMethod() && paymentStatus === 'Completed';
    $('#cashPaymentPanel').toggleClass('active', shouldShow);

    if (!shouldShow) {
      $("input[name='cash_received']").val('');
      $("input[name='cash_change']").val('0');
    }

    updateOrderSummary();
    updateCashSummary();

    if (shouldShow) {
      focusCashInput();
    }
  }

  function loadExtraFields(val) {
    $(".extra-fields").removeClass('d-block');
    $(".extra-fields").addClass('d-none');


    $(".extra-fields").attr('disabled', true);

    $("#" + val).removeClass("d-none");
    $("#" + val).addClass("d-block");


    $("#" + val).removeAttr('disabled');
  }

  $("#printBtn").click(function () {
    var customerFrame = document.getElementById("customerReceipt");
    customerFrame.focus();
    customerFrame.contentWindow.print();

    var kitchenFrame = document.getElementById("kitchenReceipt");
    kitchenFrame.focus();
    kitchenFrame.contentWindow.print();
  });

  loadExtraFields($("select[name='serving_method']").val());
  syncChoiceState('serving_method', $("select[name='serving_method']").val());
  const initialPaymentStatus = $("select[name='payment_status']").val() || $("input[name='payment_status']").val();
  if (initialPaymentStatus) {
    syncChoiceState('payment_status', initialPaymentStatus);
  }
  updateOrderSummary();
  toggleCashPanel();
  renderCashQuickButtons();
  setTimeout(function () {
    focusSearchInput();
  }, 120);

  $("select[name='serving_method']").on('change', function () {
    syncChoiceState('serving_method', $(this).val());
    loadExtraFields($(this).val());
    let scharge = 0;
    setShippingCharge();
  });

  $("select[name='payment_status']").on('change', function () {
    syncChoiceState('payment_status', $(this).val());
    if ($(this).val() === 'Completed') {
      ensureFastCashMethod();
    }
    toggleCashPanel();
  });

  $("select[name='payment_method']").on('change', function () {
    toggleCashPanel();
  });

  $(document).on('input', "input[name='cash_received']", function () {
    updateCashSummary();
  });

  $(document).on('input', "input[name='tax_amount'], input[name='discount_amount']", function () {
    if ($(this).attr('name') === 'tax_amount') {
      $(this).attr('data-tax-auto', '0').data('tax-auto', 0);
    }
    updateOrderSummary();
    updateCashSummary();
  });

  $(document).on('click', '.pos-cash-quick-btn', function () {
    const shortcut = $(this).data('cash-shortcut');
    const total = parseFloat($('#cashTotalLabel').data('total') || $('.grandTotal').text() || 0) || 0;
    let nextValue = total;

    if (shortcut === 'clear') {
      nextValue = '';
    } else if (shortcut !== 'exact') {
      nextValue = $(this).data('cash-amount') || total;
    }

    $("input[name='cash_received']").val(nextValue);
    updateCashSummary();
    focusCashInput();
  });

  $(document).on('keydown', function (event) {
    const target = event.target;
    const tagName = (target.tagName || '').toLowerCase();
    const isTypingField = tagName === 'input' || tagName === 'textarea' || tagName === 'select';

    if (event.key === '/' && !isTypingField) {
      event.preventDefault();
      focusSearchInput();
      return;
    }

    if (event.ctrlKey && event.key === 'Enter') {
      event.preventDefault();
      $('#submitBtn').trigger('click');
    }
  });

  $(document).on('click', '.pos-choice-pill', function () {
    const target = $(this).data('choice-target');
    const value = $(this).data('choice-value');
    const $select = $("select[name='" + target + "']");

    $select.val(value).trigger('change');
    syncChoiceState(target, value);
  });

  $(document).on('click', '[data-section-toggle]', function () {
    const $card = $(this).closest('[data-section-card]');
    setSectionOpen($card, !$card.hasClass('open'));
  });

  $(document).on('click', '[data-section-open="all"]', function () {
    $('[data-section-card]').each(function () {
      setSectionOpen($(this), true);
    });
  });

  $("#calcModalBtn").on('click', function () {

    $("#calcModal").modal('show');
  });
  $(document).on("input", "input[name='search']", function () {
    let keyword = $(this).val().toLowerCase();
    if (keyword.length > 0) {
      $("#posCatItems").hide();
      $("#posItems").show();
      $(".pos-item").hide();
      $(".pos-item").each(function () {
        let title = $(this).data('title').toLowerCase();

        if (title.indexOf(keyword) > -1) {
          $(this).show();
        }
      });
    } else {
      $("#posItems").hide();
      $("#posCatItems").show();
    }
  });

  $(document).on("click", "#clearCartBtn", function () {
    $(".request-loader").addClass("show");
    $.get(cartRoute, function (data) {
      if (data == "success") {
        location.reload();
      }
    });
  });


  function loadTimeFrames(date, time) {
    if (date.length > 0) {
      $.get(
        timeFramesRoute, {
        date: date
      },
        function (data) {

          let options = `<option value="" selected disabled>Pilih rentang waktu</option>`;
          if (data.status == 'success') {
            $("#deliveryTime").removeAttr('disabled');
            let timeframes = data.timeframes;
            for (let i = 0; i < timeframes.length; i++) {
              options +=
                `<option value="${timeframes[i].id}" ${time == timeframes[i].id ? 'selected' : ''}>${timeframes[i].start} - ${timeframes[i].end}</option>`
            }
          } else {
            $("#deliveryTime").attr('disabled', true);
            toastr["error"](data.message);

          }
          $("#deliveryTime").html(options);
        }
      )
    }
  }

  let charge;

  function setShippingCharge() {
    $(".request-loader").addClass("show");
    let servingMethod = $("select[name='serving_method']").val();
    getServingMethod = servingMethod || "on_table";

    if (servingMethod == 'home_delivery') {

      if (postalCode == 0) {
        if ($("input[name='shipping_charge']:checked").length > 0) {
          charge = $("input[name='shipping_charge']:checked").attr('data');
          let $checkedIn = $("input[name='shipping_charge']:checked");
          if ($checkedIn.data('free_delivery_amount') && (parseFloat($("#subtotal").text()) >= parseFloat(
            $checkedIn.data('free_delivery_amount')))) {
            charge = 0;

          } else {
            charge = $checkedIn.attr('data');
          }
        } else {

          charge = 0;
        }
      } else {
        let $selectedOpt = $("select[name='postal_code']").children('option:selected');
        if ($selectedOpt.data('free_delivery_amount') && (parseFloat($("#subtotal").text()) >= parseFloat(
          $selectedOpt.data('free_delivery_amount')))) {
          charge = 0;
        } else {
          charge = $selectedOpt.attr('data');
        }
      }
    } else {

      charge = 0.00;
    }

    $.get(shippingChargeRoute, {
      shipping_charge: charge,
      serving_method: servingMethod || 'on_table'
    }, function (data) {
      $("#customerCopy").load(location.href + " #customerCopy");
      $("#divRefresh").load(location.href + " #divRefresh", function () {
        updateOrderSummary();
        updateCashSummary();
        $(".request-loader").removeClass('show');
      });
    });
  }

  function checkShippingCharge(callback) {
    let servingMethod = $("select[name='serving_method']").val();

    if (servingMethod == "home_delivery") {

      if (postalCode == 0) {
        if ($("input[name='shipping_charge']:checked").length > 0) {
          charge = $("input[name='shipping_charge']:checked").attr('data');
          let $checkedIn = $("input[name='shipping_charge']:checked");
          if ($checkedIn.data('free_delivery_amount') && (parseFloat($("#subtotal").text()) >= parseFloat(
            $checkedIn.data('free_delivery_amount')))) {
            charge = 0;

          } else {
            charge = $checkedIn.attr('data');
          }
        } else {

          charge = 0;
        }
      } else {
        let $selectedOpt = $("select[name='postal_code']").children('option:selected');
        if ($selectedOpt.data('free_delivery_amount') && (parseFloat($("#subtotal").text()) >= parseFloat(
          $selectedOpt.data('free_delivery_amount')))) {
          charge = 0;
        } else {
          charge = $selectedOpt.attr('data');
        }
      }

      $.get(shippingChargeRoute, {
        shipping_charge: charge,
        serving_method: servingMethod || 'on_table'
      }, function (data) {
        $("#customerCopy").load(location.href + " #customerCopy");
        $("#divRefresh").load(location.href + " #divRefresh", function () {
          updateOrderSummary();
          updateCashSummary();

          if (typeof callback === 'function') {
            callback();
          }
        });
      });
    } else {
      charge = 0.00;

      if (typeof callback === 'function') {
        callback();
      }
    }
  }

  setShippingCharge();

  $(".delivery-datepicker").each(function () {
    let $this = $(this);
    $this.datepicker({
      beforeShowDay: function (date) {


        let now = new Date();

        now.setHours(0, 0, 0, 0);


        if (date < now) {
          return [false, 'na_dates'];
        } else {
          return [true, ''];
        }
      },
      onSelect: function (date, instance) {
        $this.parents('.field-input').addClass('cross-show');
        loadTimeFrames(date);
      }
    });
  });


  $(".field-input.cross i.fa-times-circle").on('click', function () {
    $(this).parents('.field-input').find('input').val('');
    $(this).parents('.field-input').removeClass('cross-show');
    $("#deliveryTime").html(`<option value="" selected disabled>Pilih rentang waktu</option>`);
    $("#deliveryTime").attr('disabled', true);
  });

  $("input[name='shipping_charge']").on('change', function () {
    setShippingCharge();
  });

  $("select[name='postal_code']").on('change', function () {
    setShippingCharge();
  });

  $(document).on('click', '#submitBtn', function (e) {
    if ($('#cashPaymentPanel').hasClass('active')) {
      const total = parseFloat($('#cashTotalLabel').data('total') || $('.grandTotal').text() || 0) || 0;
      const received = parseFloat($("input[name='cash_received']").val() || 0) || 0;

      if (!received) {
        e.stopImmediatePropagation();
        e.preventDefault();
        toastr['warning']('Masukkan nominal uang bayar terlebih dulu.');
        return false;
      }

      if (received < total) {
        e.stopImmediatePropagation();
        e.preventDefault();
        toastr['warning']('Uang bayar tidak boleh kurang dari total belanja.');
        return false;
      }
    }
  });

});

function loadCustomerName(phone) {
  const targetName = "input[name='customer_name']";
  if (phone.length > 0) {
    $(".request-loader").addClass('show');
    $(targetName).removeAttr('disabled');
    $.get("load/" + phone + "/customer-name", function (data) {
      $(".request-loader").removeClass('show');
      $(targetName).val(data.name);
    });
  } else {
    $(targetName).val('');
  }
}
