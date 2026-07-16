# -*- coding: utf-8 -*-
"""
db_search.py - Python Database Search Script

This script demonstrates "Business Logic / App Server / Application Interface" 
by using Python to connect to a MySQL database and searching for items inside a table.

Requirements:
    pip install mysql-connector-python
"""

import sys

# Try to import mysql connector library, otherwise display an easy install prompt
try:
    import mysql.connector
except ImportError:
    print("[-] Error: 'mysql-connector-python' library is not installed.")
    print("[*] Please run: pip install mysql-connector-python")
    sys.exit(1)

def search_found_items(keyword):
    """
    Connects to the database and searches found_items table using the keyword.
    """
    # 1. Establish connection to local database engine
    try:
        connection = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",  # Default password is empty for WAMP root user
            database="campus_lost_found"
        )
    except mysql.connector.Error as err:
        print(f"[-] Database connection failed: {err}")
        return

    # 2. Check if connection is active
    if connection.is_connected():
        print(f"[+] Connected to MySQL Server successfully!")
        
        # 3. Create a cursor to execute SQL statements
        cursor = connection.cursor(dictionary=True)
        
        # 4. Define search SQL query using SQL LIKE
        # Using placeholder (%s) to prevent SQL injection and insert wildcards
        sql_query = """
            SELECT id, item_name, category, location, date_found, status 
            FROM found_items 
            WHERE item_name LIKE %s OR location LIKE %s OR category LIKE %s
            ORDER BY id DESC
        """
        
        # Prepare wildcards search pattern (e.g., %keys%)
        search_pattern = f"%{keyword}%"
        query_params = (search_pattern, search_pattern, search_pattern)
        
        print(f"[*] Executing Search Query for keyword: '{keyword}'...")
        cursor.execute(sql_query, query_params)
        
        # 5. Fetch all matching results
        rows = cursor.fetchall()
        
        # 6. Process and display results
        print("\n" + "="*70)
        print(f"SEARCH RESULTS ({len(rows)} matching items found):")
        print("="*70)
        
        if len(rows) > 0:
            for idx, row in enumerate(rows, 1):
                print(f"{idx}. [{row['status']}] {row['item_name']} ({row['category']})")
                print(f"   Location: {row['location']}")
                print(f"   Date Found: {row['date_found']}")
                print("-"*70)
        else:
            print("No items found matching the keyword.")
            
        print("="*70 + "\n")
        
        # 7. Close cursor and connection
        cursor.close()
        connection.close()
        print("[+] Connection closed safely.")

if __name__ == "__main__":
    print("====================================================")
    print("Python to MySQL Database Connector Search Utility")
    print("====================================================")
    
    # Check if a keyword argument was provided via command line
    if len(sys.argv) > 1:
        search_term = sys.argv[1]
    else:
        # Prompt user for input if no command line arguments are given
        search_term = input("Enter keyword to search found property directory: ").strip()
        
    if search_term == "":
        print("[-] Error: Keyword cannot be empty.")
    else:
        search_found_items(search_term)
