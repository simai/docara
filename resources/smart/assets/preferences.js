(function(){
  // Both views of the reader settings are the Framework sf-settings element:
  // the menu view opens it from the gear (its for), the side panel stands in
  // the sf-modal sheet the gear opens (data-sf-modal-open). The element draws
  // the rows, keeps the keys and focus and reports each change; what a value
  // means is the page's (sf-settings-changed: "the page applies the setting
  // here"). This file is only that: the values the reader keeps
  // (window.DocaraReaderPreferences, applied before first paint) go into the
  // element, and the element's changes go into that store.
  var booted=false;
  function boot(){
    if(booted)return;
    var settings=document.querySelector('sf-settings[data-docara-smart="docara.preferences"]');
    var store=window.DocaraReaderPreferences;
    if(!settings||!store)return;
    booted=true;
    settings.dataset.docaraPreferencesRuntime='ready';
    var copyNode=document.getElementById('docara-runtime-copy'),messages={};
    try{messages=JSON.parse(copyNode?copyNode.textContent:'{}')}catch(error){messages={}}
    function message(id,parameters){
      var value=typeof messages[id]==='string'?messages[id]:id;
      Object.keys(parameters||{}).forEach(function(name){value=value.split('{'+name+'}').join(String(parameters[name]))});
      return value;
    }
    // The settings are the element's items: the island while the element has
    // not started, its items setting once it has read it.
    var island=settings.querySelector('script[data-sf-settings]'),declared=[];
    try{declared=island?JSON.parse(island.textContent).items||[]:[]}catch(error){declared=[]}
    function fields(){
      var items=Array.isArray(settings.items)&&settings.items.length?settings.items:declared;
      return items.filter(function(item){return item&&item.type==='choice'&&item.id});
    }
    function values(){
      var map={};
      fields().forEach(function(field){map[field.id]=store.current(field.id)});
      return map;
    }
    function restore(){if(typeof settings.setAll==='function')settings.setAll(values())}
    function announce(value){
      var status=document.querySelector('[data-docara-reader-settings-status]');
      if(!status)return;
      status.textContent='';
      requestAnimationFrame(function(){status.textContent=value});
    }
    function textOf(field,value){
      var option=(field.options||[]).filter(function(option){return option.id===value})[0];
      return option?option.text:value;
    }
    // Before the settings open on this press, the rows take the values the
    // reader has now (another tab may have changed them).
    var trigger=document.querySelector('[data-docara-reader-settings-trigger]');
    if(trigger){
      trigger.addEventListener('pointerdown',restore);
      trigger.addEventListener('keydown',function(event){if(event.key==='Enter'||event.key===' ')restore()});
    }
    customElements.whenDefined('sf-settings').then(restore);
    // The side panel's reset puts the declared values back -- the page's own,
    // the ones the items carried -- and reports each setting that moved; the
    // store drops every override at once and the moves are already applied.
    var resetting=false;
    settings.addEventListener('sf-settings-reset',function(event){
      if(event.defaultPrevented)return;
      resetting=true;
      store.reset();
      Promise.resolve().then(function(){
        resetting=false;
        restore();
        announce(message('reader.restored'));
        settings.dispatchEvent(new CustomEvent('docara-preferences-reset',{bubbles:true}));
      });
    });
    settings.addEventListener('sf-settings-changed',function(event){
      if(resetting)return;
      var detail=event.detail||{};
      var field=fields().filter(function(field){return field.id===detail.id})[0];
      if(!field)return;
      var result=store.set(field.id,String(detail.value));
      if(!result.applied){restore();return}
      announce(result.persisted?message('reader.saved',{setting:field.text,value:textOf(field,String(detail.value))}):message('reader.applied_not_saved'));
      settings.dispatchEvent(new CustomEvent('docara-preference-change',{bubbles:true,detail:{id:field.id,value:String(detail.value),persisted:result.persisted}}));
    });
    window.addEventListener('storage',function(event){
      if(event.key===store.key){store.syncExternal();restore()}
    });
  }
  document.addEventListener('docara:preferences-ready',boot);
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot,{once:true});
  else boot();
})();
