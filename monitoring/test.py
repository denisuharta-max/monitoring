import mysql.connector
from mysql.connector import Error

def test_mysql_connection():
    try:
        conn = mysql.connector.connect(
            host="127.0.0.1",
            port=3307,
            user="root",
            password="",
            database="jamatom"
        )
        if conn.is_connected():
            print("✅ MySQL connection successful!")
    except Error as e:
        print(f"❌ Error connecting to MySQL: {e}")
    finally:
        if 'conn' in locals() and conn.is_connected():
            conn.close()

if __name__ == "__main__":
    test_mysql_connection()