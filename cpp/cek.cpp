#include <iostream>

int main() {
    long long tarif;
    int hari;
    if (!(std::cin >> tarif >> hari) || tarif < 1 ||
        tarif > 1000000000 || hari < 1 || hari > 365) {
        return 2;
    }
    std::cout << tarif * hari << std::endl;
    return 0;
}
