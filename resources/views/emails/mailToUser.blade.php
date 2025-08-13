<!DOCTYPE html>
<html>
  <body>
    <p>Hi {{ $user->name }},</p>

    <p>You have successfully registered your Business Account on Bizlx.com</p>

    <p><strong>Your details:</strong></p>
    <ul>
      <li>Email: {{ $user->email }}</li>
      <li>Mobile: {{ $user->mobile_phone }}</li>
    </ul>

    <p>
      You can log in to your account here:<br>
      <a href="https://bizlx.com/business/login" target="_blank">
        https://bizlx.com/business/login
      </a>
    </p>

    <p>Thanks for joining us!</p>
  </body>
</html>
