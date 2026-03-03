const email=document.getElementById('email');
const Password=document.getElementById('Password');
const form=document.getElementById('form');
const name=document.getElementById('name');
const current_password=document.getElementById('current_password');










const email_error=document.getElementById('email_error');
const pass_error=document.getElementById('pass_error');
const username_error=document.getElementById('username_error')
const confirm_pass_error=document.getElementById('confirm_pass_error')

form.addEventListener('submit',(e)=>
{
    e.preventDefault();
    console.log('check', email)
var email_check=/^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
    if(!email.value.match(email_check))
      {
       e.preventDefault();
       email_error.innerHTML= "Valid Email is Required";
      }
      else
      {
        email_error.innerHTML="";
      }
      
      var pass_check=/^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{6,16}$/;
      if(Password.value === "")
          {
              e.preventDefault();
              pass_error.innerHTML= "Enter the valid password";
          }
        if (!Password.value.match(pass_check))
          {
          pass_error.innerHTML="Password must have atleast one uppercase,lowercase,numeric value and one special character";
          }
          else
          {
           pass_error.innerHTML="";
          }

    /* if(Password.value.length <=5)
        {
           e.preventDefault();
           pass_error.innerHTMl="password must be more than 6 characters."; 
        }
        else
        {
            pass_error.innerHTML="";
        }
    
        if(Password.value.length >=20)
            {
                e.preventDefault();
                pass_error.innerHTML="Password must be less than 20 characters.";
            }*/
            if(Password.value =='password')
                {
                    e.preventDefault();
                    pass_error.innerHTML="Password can't be password";
                }if(Password.value=="")
                    {
                        e.preventDefault();
                        pass_error.innerHTML="Please enter the password";
                    }

        if(name.value === ''|| name.value == null)
        {
        e.preventDefault();
        username_error.innerHTML="Please enter the username";
        }
        else if(!(name.value.length>3&&name.value.length<=50))
        {
        e.preventDefault();
        username_error.innerHTML="username must be greater than 3 and lessthan 50 characters";
        }
        else
        {
        username_error.innerHTML="";
        }
        if(current_password.value=="")
        {
        e.preventDefault();
        confirm_pass_error.innerHTML="Please enter the confirm password";
        }
        else if(Password.value!=current_password.value)
        {
        e.preventDefault();
        confirm_pass_error.innerHTML="incorrect password"
        }
        else if(Password.value==current_password.value)
        {
        username_error.innerHTML="";
        }

})
       


