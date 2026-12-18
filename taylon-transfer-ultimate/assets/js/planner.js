(() => {
  const money = new Intl.NumberFormat('en-IE', { style: 'currency', currency: 'EUR' });
  const eur = cents => money.format(cents / 100);
  const localDay = date => new Intl.DateTimeFormat('sv-SE', { timeZone: 'Europe/Berlin' }).format(date);
  document.querySelectorAll('form.wpt').forEach(init);

  function init(form) {
    const el = key => form.querySelector('[data-' + key + ']');
    const fields = form.elements;
    const date = fields.booking_date;
    date.min = localDay(new Date());
    date.value = localDay(new Date(Date.now() + 86400000));
    const pricing = ['passengers','luggage','baby_seats','booking_type'];
    const next = el('next');
    const options = el('options');
    const error = el('error');
    const demo = !form.dataset.submit;
    let quote, preferred, controller, timer, busy = false;

    function row(parent, label, value) {
      const line = document.createElement('div');
      const amount = document.createElement('strong');
      amount.textContent = value;
      line.append(label, amount);
      parent.append(line);
    }

    function select(item) {
      quote = item;
      preferred = item.name;
      el('summary').replaceChildren();
      row(el('summary'), 'Vehicle', eur(item.base));
      row(el('summary'), 'Child seats', eur(item.seats));
      row(el('summary'), 'Total', eur(item.total));
      next.disabled = false;
    }

    function render(list) {
      options.replaceChildren();
      if (!list.length) {
        error.textContent = 'No vehicle fits this group. Check bags, seats and passenger count.';
        return;
      }
      const active = list.find(item => item.name === preferred) || list[0];
      for (const item of list) {
        const label = document.createElement('label');
        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'vehicle_type';
        radio.value = item.name;
        radio.checked = item === active;
        radio.onchange = () => select(item);
        const description = document.createElement('span');
        description.textContent = item.name;
        const sub = document.createElement('span');
        sub.textContent = item.passengers + ' seats · ' + item.bags + ' bags';
        description.append(sub);
        label.append(radio, description, eur(item.total));
        options.append(label);
      }
      select(active);
    }

    function refresh() {
      controller?.abort();
      clearTimeout(timer);
      quote = null;
      next.disabled = true;
      error.textContent = '';
      el('summary').replaceChildren();
      el('retry').hidden = true;
      options.textContent = 'Checking fares…';
      const url = new URL(form.dataset.offers, location.href);
      for (const key of pricing) url.searchParams.set(key, fields[key].value);
      controller = new AbortController();
      const request = controller;
      const { signal } = request;
      timer = setTimeout(async () => {
        const timeout = setTimeout(() => request.abort('timeout'), 10000);
        try {
          const response = await fetch(url, { signal, cache: 'no-store' });
          const data = await response.json();
          if (signal.aborted) return;
          if (!response.ok) {
            options.textContent = '';
            error.textContent = data.message || 'Please check the trip details.';
            el('retry').hidden = response.status === 422;
            return;
          }
          render(data);
        } catch {
          if (signal.aborted && signal.reason !== 'timeout') return;
          options.textContent = 'Fares unavailable.';
          el('retry').hidden = false;
        } finally { clearTimeout(timeout); }
      }, 180);
    }

    function review(show) {
      el('trip').hidden = show;
      el('contact').hidden = el('contact').disabled = !show;
      form.querySelector('h2').textContent = show ? 'Review your ride' : 'Plan your ride';
      el('stage').textContent = show ? '02  /  REVIEW' : '01  /  JOURNEY';
      el('itinerary').textContent = fields.pickup_location.value + ' → ' + fields.dropoff_location.value +
        ' · ' + date.value + ' at ' + fields.booking_time.value + ' (Berlin) · ' +
        fields.passengers.value + ' passengers · ' + fields.luggage.value + ' bags · ' + fields.baby_seats.value + ' child seats';
      next.textContent = show ? (demo ? 'Finish preview →' : 'Submit request →') : 'Continue →';
      error.textContent = '';
      if (show) el('back').focus();
      else fields.pickup_location.focus();
    }
    el('back').onclick = () => review(false);
    el('retry').onclick = refresh;
    el('swap').onclick = () => {
      const a = fields.pickup_location, b = fields.dropoff_location;
      [a.value, b.value] = [b.value, a.value];
    };
    form.oninput = event => {
      if (pricing.includes(event.target.name)) refresh();
    };
    form.onsubmit = async event => {
      event.preventDefault();
      if (busy || !quote) return;
      const a = fields.pickup_location.value.trim(), b = fields.dropoff_location.value.trim();
      if (!a || !b || a.toLowerCase() === b.toLowerCase()) {
        error.textContent = 'Enter two different locations.';
        return;
      }
      if (el('contact').hidden) return review(true);
      const body = new FormData(form);
      body.set('action', 'ttu_submit_booking');
      body.set('nonce', form.dataset.nonce);
      body.set('quoted_total', quote.total);
      busy = next.disabled = true;
      el('back').disabled = true;
      options.querySelectorAll('input').forEach(input => input.disabled = true);
      next.textContent = 'Submitting…';
      try {
        let message = 'Preview complete. No booking was created.';
        if (!demo) {
          const response = await fetch(form.dataset.submit, { method: 'POST', body });
          const result = await response.json();
          if (!result.success) {
            review(false);
            refresh();
            error.textContent = typeof result.data === 'string' ? result.data : 'Please reload and retry.';
            return;
          }
          if (result.data.checkout_url) return location.assign(result.data.checkout_url);
          message = result.data.message + ' Reference ' + result.data.reference;
        }
        el('result').hidden = false;
        el('result').textContent = message;
        el('contact').hidden = true;
        form.querySelector('h2').textContent = demo ? 'Preview complete' : 'Request received';
        next.hidden = true;
        if (demo) {
          el('retry').hidden = false;
          el('retry').textContent = 'Plan another ride';
          el('retry').onclick = () => {
            next.hidden = false;
            el('result').hidden = true;
            el('retry').textContent = 'Retry quote';
            el('retry').onclick = refresh;
            review(false);
            refresh();
          };
        }
      } catch {
        error.textContent = 'Could not confirm receipt. Check your email before resubmitting.';
        next.textContent = 'Submit request →';
      } finally {
        busy = false;
        next.disabled = !quote;
        el('back').disabled = false;
        if (!next.hidden) options.querySelectorAll('input').forEach(input => input.disabled = false);
      }
    };
    refresh();
  }
})();
