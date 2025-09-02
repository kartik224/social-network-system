$(function () {

  // Signup with AJAX + validation
$('#signupForm').on('submit', function (e) {
  e.preventDefault();
  const form = this;
  const name = $.trim($('#full_name').val());
  const email = $.trim($('#email').val());
  const password = $.trim($('#password').val());
  const age = parseInt($('#age').val(), 10) || 0;

  let ok = true;
  const em = $('#signupError').empty();

  if (name.length === 0) { ok = false; em.append('<div>Name is required.</div>'); }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { ok = false; em.append('<div>Valid email required.</div>'); }
  if (password.length < 6) { ok = false; em.append('<div>Password must be at least 6 characters.</div>'); }
  if (age < 13 || age > 120) { ok = false; em.append('<div>Enter a valid age (13–120).</div>'); }
  if (!ok) return;

  const fd = new FormData(form);

  $.ajax({
    url: $(form).attr('action'),
    method: 'POST',
    data: fd,
    processData: false,
    contentType: false,
  }).done(function (res) {
    if (res.ok) {
      window.location.href = res.redirect || 'profile.php';
    } else {
      $('#signupError').text(res.error || 'Signup failed.');
    }
  }).fail(function () {
    $('#signupError').text('Server error.');
  });
});


  // Login AJAX
  $('#loginForm').on('submit', function (e) {
    e.preventDefault();
    const form = this;
    const data = new FormData(form);
    $('#loginBtn').prop('disabled', true);

    $.ajax({
      url: $(form).attr('action'),
      method: 'POST',
      data,
      processData: false,
      contentType: false,
    }).done(function (res) {
      if (res.ok) {
        window.location.href = res.redirect || 'profile.php';
      } else {
        $('#loginError').text(res.error || 'Login failed.');
      }
    }).fail(function () {
      $('#loginError').text('Server error.');
    }).always(function () {
      $('#loginBtn').prop('disabled', false);
    });
  });

  // Profile inline edits
  $('.editable[data-field]').on('click', function () {
    const span = $(this);
    const field = span.data('field');
    const current = span.text();
    const input = $('<input class="input" />').val(current);
    span.replaceWith(input);
    input.focus();

    input.on('blur keydown', function (ev) {
      if (ev.type === 'keydown' && ev.key !== 'Enter') return;
      const newVal = $.trim(input.val());
      if (!newVal || newVal === current) { input.replaceWith(span); span.text(current); return; }

      $.post('../api/profile.update.php', { field, value: newVal }, function (res) {
        if (res.ok) {
          span.text(newVal);
        } else {
          alert(res.error || 'Update failed');
          span.text(current);
        }
        input.replaceWith(span);
      }, 'json').fail(function () {
        alert('Server error');
        span.text(current);
        input.replaceWith(span);
      });
    });
  });

  // Profile pic upload
  $('#profilePicForm').on('change', '#profile_pic', function () {
    const form = $('#profilePicForm')[0];
    const fd = new FormData(form);

    $.ajax({
      url: '../api/profile.update.php',
      method: 'POST',
      data: fd,
      contentType: false,
      processData: false
    }).done(function (res) {
      if (res.ok && res.path) {
        $('#profileImage').attr('src', res.path);
      } else {
        alert(res.error || 'Upload failed');
      }
    }).fail(function () {
      alert('Server error');
    });
  });

  // Create post
  $('#postForm').on('submit', function (e) {
    e.preventDefault();
    const form = this;
    const fd = new FormData(form);
    $('#postBtn').prop('disabled', true);

    $.ajax({
      url: '../api/post.create.php',
      method: 'POST',
      data: fd,
      contentType: false,
      processData: false
    }).done(function (res) {
      if (res.ok && res.post) {
        $('#posts').prepend(renderPost(res.post));
        form.reset();
        $('#postMsg').text('Posted!').attr('class','success');
      } else {
        $('#postMsg').text(res.error || 'Failed to post.').attr('class','error');
      }
    }).fail(function () {
      $('#postMsg').text('Server error.').attr('class','error');
    }).always(function () {
      $('#postBtn').prop('disabled', false);
    });
  });

  // Delegated actions for like/dislike/delete
  $('#posts').on('click', '.btn-like, .btn-dislike', function () {
    const btn = $(this);
    const postId = btn.closest('.post').data('id');
    const value = btn.hasClass('btn-like') ? 1 : -1;

    $.post('../api/like.toggle.php', { post_id: postId, value }, function (res) {
      if (res.ok) {
        btn.closest('.post').find('.count-likes').text(res.likes);
        btn.closest('.post').find('.count-dislikes').text(res.dislikes);
      }
    }, 'json');
  });

  $('#posts').on('click', '.btn-delete', function () {
    const card = $(this).closest('.post');
    const postId = card.data('id');
    if (!confirm('Delete this post?')) return;

    $.post('../api/post.delete.php', { post_id: postId }, function (res) {
      if (res.ok) card.remove();
      else alert(res.error || 'Could not delete.');
    }, 'json');
  });

  function renderPost(p) {
    const img = p.image_path ? `<img class="image" src="${p.image_path}" alt="">` : '';
    return `
      <div class="post" data-id="${p.id}">
        <div class="row">
          <div><strong>${escapeHtml(p.description)}</strong></div>
          <div class="actions">
            <button class="btn btn-like">Like</button>
            <button class="btn btn-dislike">Dislike</button>
            <button class="btn danger btn-delete">Delete</button>
          </div>
        </div>
        ${img}
        <div class="counter">Likes: <span class="count-likes">${p.likes||0}</span> |
         Dislikes: <span class="count-dislikes">${p.dislikes||0}</span></div>
      </div>`;
  }

  function escapeHtml(str) {
    return $('<div/>').text(str).html();
  }
});
