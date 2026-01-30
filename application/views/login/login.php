      <style>
        .material-half-bg {
          background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .login-content {
          z-index: 10;
        }
        
        .login-box {
          background: white;
          border-radius: 20px;
          box-shadow: 0 20px 60px rgba(0,0,0,0.3);
          padding: 40px;
          animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
          from {
            opacity: 0;
            transform: translateY(30px);
          }
          to {
            opacity: 1;
            transform: translateY(0);
          }
        }
        
        .login-head {
          background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          background-clip: text;
          font-weight: 700;
          margin-bottom: 30px;
        }
        
        .form-control {
          border-radius: 10px;
          border: 2px solid #e0e0e0;
          padding: 12px 15px;
          transition: all 0.3s ease;
        }
        
        .form-control:focus {
          border-color: #667eea;
          box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
          background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
          border: none;
          border-radius: 10px;
          padding: 12px;
          font-weight: 600;
          transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
          transform: translateY(-2px);
          box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .logo {
          text-align: center;
          margin-bottom: 20px;
        }
        
        .logo h1 {
          color: white;
          font-weight: 700;
          text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
      </style>
      
      <section class="material-half-bg">
        <div class="cover"></div>
      </section>
      <section class="login-content">
        <div class="logo pb-0 mb-0" style="width:350px !important">
          <h1 style="color: white; font-size: 32px; margin-bottom: 10px;">☕ Cafe POS</h1>
            <?=$this->session->flashdata('flash') ?>
        </div>
        <div class="login-box pt-0">

          <form class="login-form" method="POST" action="<?=base_url('admin/login/auth')?>">
            <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i> SIGN IN</h3>
            <div class="form-group">
              <label class="control-label">USERNAME</label>
              <input class="form-control" type="text" placeholder="Enter your username" name="username" autofocus autocomplete="off" value="<?=set_value('username')?>">
              <?= form_error('username', '<small class="text-danger">','</small>');?>
            </div>
            <div class="form-group">
              <label class="control-label">PASSWORD</label>
              <input class="form-control" type="password" placeholder="Enter your password" name="password">
              <?= form_error('password', '<small class="text-danger">','</small>');?>
            </div>
            <hr>
            <div class="form-group btn-container pb-5">
              <button class="btn btn-primary btn-block" type="submit"><i class="fa fa-sign-in fa-lg fa-fw"></i> SIGN IN</button>
            </div>
          </form>
        </div>
      </section>