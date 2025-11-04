  const Toast = Swal.mixin({
    toast: true,               // Makes it a toast
    position: 'top-end',       // Top-right corner
    showConfirmButton: false,  // No "OK" button
    timer: 3000,               // Auto close after 3 seconds
    timerProgressBar: true,    // Show progress bar
    didOpen: (toast) => {
      toast.addEventListener('mouseenter', Swal.stopTimer)
      toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
  });

  function showSuccess(message = 'Success!') {
    Toast.fire({
      icon: 'success',    // success, error, warning, info, question
      title: message
    });
  }

  function showError(message = 'Something went wrong!') {
    Toast.fire({
      icon: 'error',
      title: message
    });
  }

  function showInfo(message = 'Here is some info!') {
    Toast.fire({
      icon: 'info',
      title: message
    });
  }

  function showWarning(message = 'Be careful!') {
    Toast.fire({
      icon: 'warning',
      title: message
    });
  }

  function showQuestion(message = 'What do you want?') {
    Toast.fire({
      icon: 'question',
      title: message
    });
  }