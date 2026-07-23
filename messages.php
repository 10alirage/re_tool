<?php
if(!session_id()){ session_start(); }
if(!isset($_SESSION['uid'])){ header('Location: index.php'); exit; }
include 'admin/php_files/config.php';
$title = 'Messages';
include 'header.php';
?>
<div id="main-content" class="container">
  <div class="row">
    <div class="col-md-4">
      <div class="single-box">
        <h4>Your Conversations</h4>
        <div id="conversations-list"></div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="single-box">
        <h4>Conversation</h4>
        <div id="chat-box" style="height:400px; overflow:auto; border:1px solid #eee; padding:10px"></div>
        <div style="margin-top:8px;">
          <textarea id="chat-message" class="form-control" rows="3"></textarea>
          <button id="send-message" class="btn btn-primary" style="margin-top:6px">Send</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
var currentConv = 0;
function loadConversations(){
  fetch('admin/php_files/chat.php?action=list').then(r=>r.json()).then(data=>{
    if(data.status=='ok'){
      console.log('chat list response', data);
      var out='';
      if(!data.conversations || data.conversations.length===0){
        out = '<div class="text-muted">No conversations found.</div>';
      } else {
        data.conversations.forEach(function(c){
          var name = c.uname || ('User '+c.id);
          out += '<div class="conv-item" data-id="'+c.id+'" style="padding:6px;border-bottom:1px solid #eee;cursor:pointer;">'+
                 '<strong>'+name+'</strong><br><small>'+ (c.last_message?c.last_message:'') +'</small>' + (c.unread>0?('<span class="badge" style="background:#d9534f;float:right">'+c.unread+'</span>'):'') +
                 '</div>';
        });
      }
      document.getElementById('conversations-list').innerHTML = out;
    } else {
      console.error('chat list error', data);
      document.getElementById('conversations-list').innerHTML = '<div class="text-danger">Could not load conversations: '+ (data.message||'Unknown error') +'</div><pre>'+JSON.stringify(data,null,2)+'</pre>';
    }
  });
}

function loadMessages(conv){
  currentConv = conv;
  fetch('admin/php_files/chat.php?action=get_messages&conversation_id='+conv).then(r=>r.json()).then(data=>{
    if(data.status=='ok'){
      var out='';
      data.messages.forEach(function(m){
        out += '<div style="margin-bottom:8px"><strong>'+ (m.uname || 'You') +'</strong><div>'+m.message+'</div><small class="text-muted">'+m.created_at+'</small></div>';
      });
      var box = document.getElementById('chat-box');
      box.innerHTML = out; box.scrollTop = box.scrollHeight;
      // refresh conversations list to update unread
      loadConversations();
    }
  });
}

document.addEventListener('DOMContentLoaded', function(){
  loadConversations();
  document.getElementById('conversations-list').addEventListener('click', function(e){
    var el = e.target; while(el && !el.classList.contains('conv-item')) el = el.parentNode;
    if(el){ var id = el.getAttribute('data-id'); loadMessages(id); }
  });
  document.getElementById('send-message').addEventListener('click', function(){
    var msg = document.getElementById('chat-message').value.trim();
    if(msg=='' || currentConv==0) return;
    var form = new FormData(); form.append('action','send'); form.append('conversation_id', currentConv); form.append('message', msg);
    fetch('admin/php_files/chat.php',{ method:'POST', body: form }).then(r=>r.json()).then(d=>{
      if(d.status=='ok'){ document.getElementById('chat-message').value=''; loadMessages(currentConv); }
    });
  });
  // auto open conv if given in URL
  var params = new URLSearchParams(window.location.search);
  if(params.has('conv')){ loadMessages(params.get('conv')); }
  // poll for new messages every 3s
  setInterval(function(){ if(currentConv>0) loadMessages(currentConv); else loadConversations(); },3000);
});
</script>
<?php include 'footer.php'; ?>