var can_process = true;

window.onload = function () {
    require(
        ['jquery', 'core/notification'], function ($, Notification) {
            $('#btnProcess').click(
                function () {
                    if (!can_process) {
                        return false;
                    }

                    let formerrormessage = $('#course_templates_validation_error_message');
                    let formdateerrormessage = $('#course_templates_date_validation_error_message');
                    let coursename = $('#course_name');
                    let coursenamemessage = $('#course_name_message');
                    // let courseshortname = $('#course_short_name');
                    // let courseshortnamemessage = $('#course_short_name_message');
                    let customfield_enrollment_key = $('#customfield_enrollment_key');
                    let customfield_enrollment_keymessage = $('#customfield_enrollment_key_message');
                    let course_date_start = $("#course_date_start");
                    let course_date_end = $("#course_date_end");
                    let course_date_start_message = $("#course_date_date_message");
                    let course_date_end_message = $("#course_date_end_message");
                    let formvalidation = true;

                    if (!coursename.val()) {
                        coursename.css('border-color', 'red');

                        if (!coursenamemessage.length) {
                            coursename.before('<div id="course_name_message" class="for-control-feedback invalid-feedback" style="display: block;">   - '
                                + formerrormessage.attr('data-validation-message')
                                + '</div>'
                            );
                        }

                        formvalidation = false;
                    } else {
                        coursename.css('border-color', 'black');

                        if (coursenamemessage.length) {
                            coursenamemessage.remove();
                        }
                    }
                    
                    if (!course_date_start.val()) {
                        course_date_start.css('border-color', 'red');

                        if (!course_date_start_message.length) {
                            course_date_start.after('<div id="course_date_start_message" class="for-control-feedback invalid-feedback" style="display: block;">   - '
                                + "Required" //formerrormessage.attr('data-validation-message')
                                + '</div>'
                            );
                        }

                        formvalidation = false;
                    } else {
                        course_date_start.css('border-color', 'black');

                        if (course_date_start_message.length) {
                            course_date_start_message.remove();
                        }
                    }

                    if (!course_date_end.val()) {
                        course_date_end.css('border-color', 'red');

                        if (!course_date_end_message.length) {
                            course_date_end.after('<div id="course_date_end_message" class="for-control-feedback invalid-feedback" style="display: block;">   - '
                                + formerrormessage.attr('data-validation-message')
                                + '</div>'
                            );
                        }

                        formvalidation = false;
                    } else {
                        course_date_end.css('border-color', 'black');

                        if (course_date_end_message.length) {
                            course_date_end_message.remove();
                        }
                    }

                    // now check on timing of before and after
                    var start_datetime = $('#start_datetime_h').val() + ':' + $('#start_datetime_m').val();
                    var end_datetime = $('#end_datetime_h').val() + ':' + $('#end_datetime_m').val();
                    if(formvalidation){
                        var start_date_time = new Date(course_date_start.val() +" " +start_datetime);
                        var end_date_time = new Date(course_date_end.val() +" " +end_datetime);
                        if(end_date_time < start_date_time){
                            course_date_end.css('border-color', 'red');

                            if (!course_date_end_message.length) {
                                course_date_end.after('<div id="course_date_end_message" class="for-control-feedback invalid-feedback" style="display: block;">   - '
                                    + formdateerrormessage.attr('data-validation-message')
                                    + '</div>'
                                );
                            }
    
                            formvalidation = false;
                        }else {
                            course_date_end.css('border-color', 'black');
    
                            if (course_date_end_message.length) {
                                course_date_end_message.remove();
                            }
                        }
                    }

                    // if (!courseshortname.val()) {
                    //     courseshortname.css('border-color', 'red');

                    //     if (!courseshortnamemessage.length) {
                    //         courseshortname.before('<span id="course_short_name_message" class="for-control-feedback invalid-feedback" style="display: block;">   - '
                    //             + formerrormessage.attr('data-validation-message')
                    //             + '</span>'
                    //         );
                    //     }

                    //     formvalidation = false;
                    // } else {
                    //     courseshortname.css('border-color', 'black');

                    //     if (courseshortnamemessage.length) {
                    //         courseshortnamemessage.remove();
                    //     }
                    // }

                    if (!customfield_enrollment_key.val()) {
                        customfield_enrollment_key.css('border-color', 'red');

                        if (!customfield_enrollment_key.length) {
                            customfield_enrollment_key.before('<span id="customfield_enrollment_key_message" class="for-control-feedback invalid-feedback" style="display: block;">   - '
                                + formerrormessage.attr('data-validation-message')
                                + '</span>'
                            );
                        }

                        formvalidation = false;
                    } else {
                        customfield_enrollment_key.css('border-color', 'black');

                        if (customfield_enrollment_keymessage.length) {
                            customfield_enrollment_keymessage.remove();
                        }
                    }

                    if (!formvalidation) {
                        return false;
                    }

                    can_process = false;

                    var post_data = "course_short_name=" + $('#course_name').val() + "&course_name=" + $('#course_name').val();
                    // var start_datetime = $('#start_datetime_h').val() + ':' + $('#start_datetime_m').val();
                    // var end_datetime = $('#end_datetime_h').val() + ':' + $('#end_datetime_m').val();
                    //if($('#start_datetime').length >0){
                    post_data = post_data + '&start_datetime=' + start_datetime;
                    //}
                    //if($('#end_datetime').length >0){
                    post_data = post_data + '&end_datetime=' + end_datetime;
                    //}
                    if($('#location').length >0) {
                        post_data = post_data + '&location=' +  $('#location').val();
                    }
                    post_data = post_data + '&course_date_start=' + $('#course_date_start').val();
                    post_data = post_data + '&course_date_end=' + $('#course_date_end').val();

                    // Revamp - Add enrollment key
                    post_data = post_data + '&customfield_enrollment_key=' + $("#customfield_enrollment_key").val();
                    post_data = post_data + '&coursereference_field=' + $("#coursereference_field").val();
                    post_data = post_data + '&course_allow_student_see_result=' + $("#course_allow_student_see_result:checked").val();
                    post_data = post_data + '&coursegradepermission_field=' + $("#menucoursegradepermission_field").val();

                    $.ajax(
                        {
                            type: "post",
                            url: $('#process_request_url').val(),
                            data: post_data,
                            dataType: "json",
                            beforeSend: function () {
                                $('#btnProcess').parent().children().hide();
                                $('#btnProcess').after('<div id="local-course-templates-throbber"></div>');
                            },
                            success: function (data, textStatus) {
                                console.log("Success",data,textStatus);
                                if (
                                    typeof data !== 'undefined'
                                    && data.status == 1
                                ) {
                                    $('#local-course-templates-throbber').hide();
                                    if ($('#jump_to').val() == 1) {
                                        window.location.href = $('#success_returnurl').val() + "/course/view.php?id=" + data.id;
                                    } else {
                                        window.location.href = $('#success_returnurl').val() + "/course/edit.php?id=" + data.id;
                                    }
                                } else {
                                    Notification.fetchNotifications();
                                    $('#local-course-templates-throbber').remove();
                                    $('#btnProcess').parent().children().show();
                                }

                                can_process = true;
                            },
                            error: function (request, status, error) {
                                console.log("Error",request,status,error);
                                if (typeof request.responseText !== 'undefined') {
                                    var jsonPos, jsonString, data;

                                    jsonPos = request.responseText.indexOf('{"status":');

                                    if (jsonPos !== -1) {
                                        jsonString = request.responseText.substr(jsonPos);

                                        try {
                                            data = JSON.parse(jsonString);
                                        } catch(e) {
                                            $('#local-course-templates-throbber').remove();

                                            window.location.href = $('#success_returnurl').val()
                                                + "/course/management.php";
                                        }

                                        if (
                                            typeof data !== 'undefined'
                                            && data.status == 1
                                        ) {
                                            $('#local-course-templates-throbber').hide();

                                            if ($('#jump_to').val() == 1) {
                                                window.location.href = $('#success_returnurl').val()
                                                    + "/course/view.php?id=" + data.id;
                                            } else {
                                                window.location.href = $('#success_returnurl').val()
                                                    + "/course/edit.php?id=" + data.id;
                                            }
                                        } else {
                                            $('#local-course-templates-throbber').remove();

                                            window.location.href = $('#success_returnurl').val()
                                                + "/course/management.php";
                                        }
                                    } else {
                                        $('#local-course-templates-throbber').remove();

                                        window.location.href = $('#success_returnurl').val()
                                            + "/course/management.php";
                                    }
                                } else {
                                    $('#local-course-templates-throbber').remove();

                                    window.location.href = $('#success_returnurl').val()
                                        + "/course/management.php";
                                }

                                can_process = true;
                            }
                        }
                    );
                }
            );
        }
    );
};