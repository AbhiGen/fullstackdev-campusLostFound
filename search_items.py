import mysql.connector
import sys

def connect_db():
    try:
        # Connect to the WAMP MySQL database
        # Default WAMP MySQL root has no password
        conn = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="campus_lost_found"
        )
        return conn
    except mysql.connector.Error as err:
        print(f"Error connecting to MySQL Database: {err}")
        print("Please ensure your WAMP server is running and mysql-connector-python is installed.")
        print("Install using: pip install mysql-connector-python")
        sys.exit(1)

def search_items(keyword):
    conn = connect_db()
    cursor = conn.cursor(dictionary=True)
    
    print(f"\n--- Searching for '{keyword}' ---\n")
    
    # 1. Search in Found Items
    print(">>> FOUND ITEMS <<<")
    query_found = """
        SELECT item_name, category, location, date_found, status 
        FROM found_items 
        WHERE item_name LIKE %s OR description LIKE %s
    """
    search_pattern = f"%{keyword}%"
    cursor.execute(query_found, (search_pattern, search_pattern))
    found_results = cursor.fetchall()
    
    if found_results:
        for item in found_results:
            print(f"- {item['item_name']} ({item['category']}) found at {item['location']} on {item['date_found']}. Status: {item['status']}")
    else:
        print("No matching found items.")
        
    print("\n>>> LOST REPORTS <<<")
    # 2. Search in Lost Items
    query_lost = """
        SELECT item_name, category, location, date_lost 
        FROM lost_items 
        WHERE item_name LIKE %s OR description LIKE %s
    """
    cursor.execute(query_lost, (search_pattern, search_pattern))
    lost_results = cursor.fetchall()
    
    if lost_results:
        for item in lost_results:
            print(f"- {item['item_name']} ({item['category']}) lost at {item['location']} on {item['date_lost']}.")
    else:
        print("No matching lost reports.")
        
    print("\n-------------------------------\n")
    
    cursor.close()
    conn.close()

if __name__ == "__main__":
    print("Welcome to the Campus Lost & Found - Advanced Python Search")
    while True:
        try:
            keyword = input("Enter a keyword to search (or type 'quit' to exit): ")
            if keyword.lower() == 'quit':
                print("Exiting search tool. Goodbye!")
                break
            elif keyword.strip() == "":
                print("Please enter a valid keyword.")
                continue
                
            search_items(keyword)
        except KeyboardInterrupt:
            print("\nExiting search tool. Goodbye!")
            break
