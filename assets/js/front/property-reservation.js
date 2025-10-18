document.addEventListener('DOMContentLoaded', (e) => {
  const { button_id, form_id, ajax_url, nonce, action } = window.simaks_plugin_property_reservation;

  document.getElementById(form_id).addEventListener('submit', (e) => {
    e.preventDefault();
  });

  document.getElementById(button_id).addEventListener('click', async (e) => {
    e.preventDefault();

    const formdata = new FormData(document.getElementById(form_id));

    formdata.append('action', action);
    formdata.append('nonce', nonce);

    try {
      const response = await fetch(ajax_url, {
        method: 'POST',
        body: formdata,
      });

      const data = await response.json();
      console.log(data);

    } catch (error) {
      console.log(error);
    }
  });

});