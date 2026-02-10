#!/bin/bash

# Define the target PHP file
TARGET_FILE="/var/www/html/moodle_modli/mod/quiz/renderer.php"

# Text to insert (escape the double quotes)
INSERTION_TEXT="include_once(dirname(__FILE__).\"/rev_render_quiz_grade.inc.php\");"

# Check if the file exists
if [[ ! -f "$TARGET_FILE" ]]; then
  echo "Error: File '$TARGET_FILE' does not exist."
  exit 1
fi

# Check if the text already exists using grep
grep -q "$INSERTION_TEXT" "$TARGET_FILE"

# If grep exits silently (text found - return code 0), exit the script
if [[ $? -eq 0 ]]; then
  echo "Text already found in '$TARGET_FILE'"
  exit 0
fi

# Text not found, so modify the file
echo "Text not found, adding it to '$TARGET_FILE'"
TMP_FILE="temp_$(date +%s)"

# Create a temporary copy of the file
#awk '{print}' "$TARGET_FILE" > "$TMP_FILE"

# Find the line containing "html_writer::table($table);"
FOUND=false
while IFS= read -r line; do
  if [[ "$line" == *"html_writer::table(\$table);"* ]]; then
    FOUND=true
    echo "$line" >> "$TMP_FILE"
    echo "$INSERTION_TEXT" >> "$TMP_FILE"
  else
    echo "$line" >> "$TMP_FILE"
  fi
done < "$TARGET_FILE"

# Flag to track if insertion already happened
#INSERTED=false

# Process the file line by line
#while IFS= read -r line; do
#  # Check if the line contains the target text
#  if [[ "$line" == *"html_writer::table(\$table);"* ]]; then
#    # If not already inserted and target text found
#    if [[ $INSERTED == false ]]; then
#      echo "$line"
#      echo "$INSERTION_TEXT"
#      INSERTED=true  # Set flag to prevent further insertions
#    fi
#  else
#    echo "$line"
#  fi
#done < "$TARGET_FILE"

# Replace the original file with the temporary one (if modification happened)
if [[ $FOUND == true ]]; then
  mv "$TMP_FILE" "$TARGET_FILE"
  echo "Text added successfully to '$TARGET_FILE'"
else
  echo "Text not found in a suitable location for insertion."
  rm "$TMP_FILE"
fi

