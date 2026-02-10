function rev_lazyLoadScript(src, callback) {
    // Create a new script element
    const script = document.createElement('script');
    script.type = 'text/javascript';
    script.src = src;
  
    // Attach the callback function to handle script load event
    if (script.readyState) { // IE specific for older browsers
      script.onreadystatechange = function() {
        if (script.readyState === "loaded" || script.readyState === "complete") {
          script.onreadystatechange = null; // Prevent memory leaks
          callback();
        }
      };
    } else {
      script.onload = callback;
    }
  
    // Append the script to the head or body (depending on your preference)
    document.head.appendChild(script);
  }

  window.addEventListener('load',(event)=>{
    require(['jquery'], function ($) {
        // $('#course_templates_course_cat_list').jstree();
        jQuery = jQuery || $;
        if(script_to_load){
            rev_lazyLoadScript(script_to_load,(ee)=>{
                // $('#course_templates_course_cat_list').jstree();
                $('#course_templates_course_cat_container').simpleTree({
                    searchBox:$("#course_templates_course_cat_search"),
                    searchMinInputLength: 2
                },[rtv_simple_tree_data|| {}]);
                $('#course_templates_course_cat_container').on("simpleTree:change",function(e,selected){
                    if(typeof(selected) == "undefined"){
                        $("input[name='course_parent_category_id']").val('');
                    }else{
                        $("input[name='course_parent_category_id']").val(selected.value);
                    }
                });
            })
        }
        
        
    });
});